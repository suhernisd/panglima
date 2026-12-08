<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityAttempt;
use App\Models\ActivityQuestion;
use App\Services\XpService;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Illuminate\Support\Facades\Auth;

class MemberQuizController extends Controller
{
    /**
     * Daftar kuis anggota.
     */
    public function index(): View
    {
        $quizzes = Activity::with([
                'literacyDomain',
                'quizSetting',
                'bankQuestions',
            ])
            ->where('type', 'quiz')
            ->where('status', 'published')
            ->latest()
            ->paginate(12);

        return view('panglima.quizzes.index', compact('quizzes'));
    }

    /**
     * Memulai pengerjaan kuis.
     */
    public function start(Activity $activity): RedirectResponse
    {


        abort_unless(
            $activity->type === 'quiz'
            && $activity->status === 'published',
            404
        );

        $setting = $activity->quizSetting;

        if (! $setting) {
            return back()->with('error', 'Pengaturan kuis belum tersedia.');
        }

        // Lanjutkan pengerjaan yang masih aktif.
        $activeAttempt = ActivityAttempt::where('user_id', auth::id())
            ->where('activity_id', $activity->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        
        if ($activeAttempt) {
            $expiresAt = data_get($activeAttempt->details, 'expires_at');

            if ($expiresAt && now()->greaterThanOrEqualTo($expiresAt)) {
                $activeAttempt->update(['status' => 'expired']);
            } else {
                return redirect()->route(
                    'panglima.quizzes.take',
                    $activity->slug
                );
            }
        }



        try {
            $attempt = DB::transaction(function () use ($activity, $setting) {
                $questions = $this->selectQuestions($activity, $setting);

                if ($questions->count() !== (int) $setting->question_limit) {
                    throw new RuntimeException(
                        'Jumlah soal aktif tidak mencukupi sesuai pengaturan kuis.'
                    );
                }

                $snapshot = $questions->map(function ($question) use ($setting) {
                    $options = $question->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'text' => $option->option_text,
                            'is_correct' => (bool) $option->is_correct,
                        ];
                    })->values();

                    if ($setting->shuffle_options) {
                        $options = $options->shuffle()->values();
                    }

                    return [
                        'id' => $question->id,
                        'question' => $question->question,
                        'question_type' => $question->question_type,
                        'points' => (int) $question->points,
                        'explanation' => $question->explanation,
                        'options' => $options->all(),
                        'answer' => null,
                    ];
                })->values();

                if ($setting->shuffle_questions) {
                    $snapshot = $snapshot->shuffle()->values();
                }

                $startedAt = now();

                $expiresAt = $setting->time_limit_seconds
                    ? $startedAt->copy()->addSeconds(
                        $setting->time_limit_seconds
                    )
                    : null;

                return ActivityAttempt::create([
                    'user_id' => auth::id(),
                    'activity_id' => $activity->id,
                    'activity_version' => $activity->version,
                    'score' => 0,
                    'max_score' => (int) $snapshot->sum('points'),
                    'xp_delta' => 0,
                    'status' => 'in_progress',
                    'details' => [
                        'questions' => $snapshot->all(),
                        'started_at' => $startedAt->toDateTimeString(),
                        'expires_at' => $expiresAt?->toDateTimeString(),
                    ],
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route(
            'panglima.quizzes.take',
            $activity->slug
        );
    }

    /**
     * Memilih soal berdasarkan pengaturan kuis.
     */
    private function selectQuestions(Activity $activity, $setting)
    {
        $assignments = DB::table('activity_question_group_assignments')
            ->where('activity_id', $activity->id)
            ->get();

        if ($assignments->isEmpty()) {
            throw new RuntimeException('Kelompok soal belum ditentukan.');
        }

        $groups = [];

        foreach ($assignments as $assignment) {
            $questions = ActivityQuestion::with('options')
                ->where('question_group_id', $assignment->question_group_id)
                ->where('is_active', true)
                ->whereIn('id', function ($query) use ($activity) {
                    $query->select('activity_question_id')
                        ->from('activity_question_assignments')
                        ->where('activity_id', $activity->id);
                })
                ->get();

            $groups[] = [
                'assignment' => $assignment,
                'questions' => $questions,
            ];
        }

        $selected = collect();

        if ($setting->question_selection_method === 'manual') {
            foreach ($groups as $group) {
                $quota = (int) $group['assignment']->question_limit;

                if ($quota === 0) {
                    continue;
                }

                if ($group['questions']->count() < $quota) {
                    throw new RuntimeException(
                        'Jumlah soal aktif pada salah satu kelompok tidak mencukupi.'
                    );
                }

                $selected = $selected->concat(
                    $group['questions']->shuffle()->take($quota)
                );
            }

            return $selected->values();
        }

        // Pemilihan otomatis secara proporsional.
        $totalAvailable = collect($groups)->sum(
            fn ($group) => $group['questions']->count()
        );

        $limit = (int) $setting->question_limit;

        if ($totalAvailable < $limit || $totalAvailable === 0) {
            throw new RuntimeException('Jumlah soal aktif tidak mencukupi.');
        }

        $quotas = [];
        $remainders = [];
        $allocated = 0;

        foreach ($groups as $index => $group) {
            $count = $group['questions']->count();
            $exact = $limit * $count / $totalAvailable;

            $quotas[$index] = (int) floor($exact);
            $remainders[$index] = $exact - floor($exact);
            $allocated += $quotas[$index];
        }

        while ($allocated < $limit) {
            $candidates = [];

            foreach ($groups as $index => $group) {
                if ($quotas[$index] < $group['questions']->count()) {
                    $candidates[] = $index;
                }
            }

            if (empty($candidates)) {
                break;
            }

            usort(
                $candidates,
                fn ($a, $b) => $remainders[$b] <=> $remainders[$a]
            );

            $index = $candidates[0];

            $quotas[$index]++;
            $remainders[$index] = -1;
            $allocated++;
        }

        foreach ($groups as $index => $group) {
            if ($quotas[$index] > 0) {
                $selected = $selected->concat(
                    $group['questions']
                        ->shuffle()
                        ->take($quotas[$index])
                );
            }
        }

        return $selected->values();
    }

    /**
     * Halaman pengerjaan kuis.
     */
    public function take(Activity $activity): View|RedirectResponse
    {
        abort_unless($activity->type === 'quiz', 404);

        $attempt = ActivityAttempt::where('user_id', auth::id())
            ->where('activity_id', $activity->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if (! $attempt) {
            return redirect()
                ->route('panglima.quizzes.index')
                ->with('error', 'Tidak ada pengerjaan kuis yang sedang berlangsung.');
        }

        $details = $attempt->details ?? [];
        $expiresAt = data_get($details, 'expires_at');


        if ($expiresAt && now()->greaterThanOrEqualTo($expiresAt)) {
            $attempt->update(['status' => 'expired']);

            return redirect()
                ->route('panglima.quizzes.index')
                ->with('error', 'Waktu pengerjaan kuis telah berakhir.');
        }

        // Kunci jawaban tidak boleh dikirim ke browser.
        // Kunci jawaban tetap disimpan di server.
        // Browser hanya menerima status jawaban dan teks pilihan.
        $questions = collect($details['questions'] ?? [])
            ->map(function ($question) {
                $isChecked = (bool) ($question['checked'] ?? false);

                $question['options'] = collect($question['options'] ?? [])
                    ->map(fn ($option) => [
                        'id' => $option['id'],
                        'text' => $option['text'],
                    ])
                    ->values()
                    ->all();

                // Kunci dan pembahasan hanya dikirim
                // setelah soal tersebut diperiksa.
                if (! $isChecked) {
                    unset(
                        $question['explanation'],
                        $question['correct_option_id'],
                        $question['is_correct_answer']
                    );
                } else {
                    unset($question['is_correct_answer']);
                }

                return $question;
            })
            ->values();


        return view('panglima.quizzes.take', compact(
            'activity',
            'attempt',
            'questions',
            'expiresAt'
        ));
    }


    /**
     * Memeriksa jawaban kuis secara langsung.
     */
    public function checkAnswer(
        Request $request,
        Activity $activity
    ): JsonResponse {
        $validated = $request->validate([
            'question_index' => ['required', 'integer', 'min:0'],
            'option_id' => ['required', 'integer'],
        ]);

        $attempt = ActivityAttempt::where('user_id', auth::id())
            ->where('activity_id', $activity->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if (! $attempt) {
            return response()->json([
                'message' => 'Pengerjaan kuis tidak ditemukan.',
            ], 404);
        }

        $details = $attempt->details ?? [];
        $expiresAt = data_get($details, 'expires_at');

        if ($expiresAt && now()->greaterThanOrEqualTo($expiresAt)) {
            $attempt->update(['status' => 'expired']);

            return response()->json([
                'message' => 'Waktu pengerjaan kuis telah berakhir.',
            ], 422);
        }

        $index = (int) $validated['question_index'];
        $questions = $details['questions'] ?? [];

        if (! isset($questions[$index])) {
            return response()->json([
                'message' => 'Soal tidak ditemukan.',
            ], 404);
        }

        $question = $questions[$index];

        // Jangan izinkan pemeriksaan ulang soal yang sudah dijawab.
        if (! empty($question['checked'])) {
            return response()->json([
                'message' => 'Soal ini sudah dijawab.',
            ], 422);
        }

        $selectedOption = collect($question['options'] ?? [])
            ->firstWhere('id', (int) $validated['option_id']);

        if (! $selectedOption) {
            return response()->json([
                'message' => 'Pilihan jawaban tidak valid.',
            ], 422);
        }

        $correctOption = collect($question['options'] ?? [])
            ->firstWhere('is_correct', true);

        if (! $correctOption) {
            return response()->json([
                'message' => 'Kunci jawaban soal belum tersedia.',
            ], 422);
        }

        $isCorrect = (int) $selectedOption['id']
            === (int) $correctOption['id'];

        // Simpan jawaban anggota dan status pemeriksaan.
        $questions[$index]['answer'] = (int) $selectedOption['id'];
        $questions[$index]['checked'] = true;
        $questions[$index]['is_correct_answer'] = $isCorrect;
        $questions[$index]['correct_option_id'] = (int) $correctOption['id'];

        $details['questions'] = $questions;

        $attempt->details = $details;
        $attempt->save();

        return response()->json([
            'success' => true,
            'is_correct' => $isCorrect,
            'selected_option_id' => (int) $selectedOption['id'],
            'correct_option_id' => (int) $correctOption['id'],
            'explanation' => $question['explanation'] ?? null,
            'message' => $isCorrect
                ? 'Hebat! Jawaban kamu benar.'
                : 'Belum tepat. Perhatikan jawaban yang benar.',
        ]);
    }

    /**
     * Menyelesaikan kuis dan menyimpan nilai serta XP.
     */
   public function complete(
        Activity $activity,
        XpService $xpService
    ): JsonResponse {

        if ($activity->type !== 'quiz') {
            return response()->json([
                'message' => 'Aktivitas ini bukan kuis.',
            ], 404);
        }

        $attempt = ActivityAttempt::where('user_id', auth::id())
            ->where('activity_id', $activity->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if (! $attempt) {
            return response()->json([
                'message' => 'Pengerjaan kuis tidak ditemukan.',
            ], 404);
        }

        $details = $attempt->details ?? [];
        $expiresAt = data_get($details, 'expires_at');

        if ($expiresAt && now()->greaterThanOrEqualTo($expiresAt)) {
            $attempt->update([
                'status' => 'expired',
            ]);

            return response()->json([
                'message' => 'Waktu pengerjaan kuis telah berakhir.',
            ], 422);
        }

        $questions = $details['questions'] ?? [];

        if (empty($questions)) {
            return response()->json([
                'message' => 'Soal kuis tidak ditemukan.',
            ], 422);
        }

        foreach ($questions as $question) {
            if (empty($question['checked'])) {
                return response()->json([
                    'message' => 'Masih ada soal yang belum diperiksa.',
                ], 422);
            }
        }

        $score = 0;
        $maxScore = 0;

        foreach ($questions as $question) {
            $points = (int) ($question['points'] ?? 0);

            $maxScore += $points;

            if (! empty($question['is_correct_answer'])) {
                $score += $points;
            }
        }

        if ($maxScore <= 0) {
            return response()->json([
                'message' => 'Bobot soal kuis tidak valid.',
            ], 422);
        }

        try {
            $details['score'] = $score;
            $details['max_score'] = $maxScore;

            $user = request()->user();

            if (! $user) {
                return response()->json([
                    'message' => 'Silakan masuk terlebih dahulu.',
                ], 401);
            }

            $xpService->completeQuizAttempt(
                $user,
                $activity,
                $attempt,
                $score,
                $maxScore,
                $details
            );

        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first()
                    ?? 'Kuis gagal diselesaikan.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Kuis berhasil diselesaikan! Nilai kamu {$score} dari {$maxScore}.",
            'redirect' => route('panglima.quizzes.result', [
                'activity' => $activity->slug,
                'attempt' => $attempt->id,
            ]),
        ]);
    }



    /**
     * Menampilkan hasil kuis dan leaderboard.
     */
    public function result(
        Activity $activity,
        ActivityAttempt $attempt
    ): View {
        abort_unless(
            $activity->type === 'quiz'
            && $activity->status === 'published',
            404
        );

        // Hasil pribadi hanya boleh dilihat pemilik percobaan.
        abort_unless(
            (int) $attempt->user_id === (int) Auth::id()
            && (int) $attempt->activity_id === (int) $activity->id
            && $attempt->status === 'completed',
            404
        );

        $details = $attempt->details ?? [];
        $questions = data_get($details, 'questions', []);

        $correctCount = collect($questions)
            ->filter(fn ($question) =>
                (bool) ($question['checked'] ?? false)
                && (bool) ($question['is_correct_answer'] ?? false)
            )
            ->count();

        $wrongCount = collect($questions)
            ->filter(fn ($question) =>
                (bool) ($question['checked'] ?? false)
                && ! (bool) ($question['is_correct_answer'] ?? false)
            )
            ->count();

        // Leaderboard seluruh versi kuis.
        $allRankings = $this->buildLeaderboard($activity);

        // Cari posisi anggota yang sedang melihat hasil.
        $rankIndex = $allRankings->search(
            fn ($record) =>
                (int) $record->user_id === (int) $attempt->user_id
        );

        $currentRank = $rankIndex === false
            ? null
            : $rankIndex + 1;

        return view('panglima.quizzes.result', [
            'activity' => $activity,
            'attempt' => $attempt,
            'correctCount' => $correctCount,
            'wrongCount' => $wrongCount,
            'currentRank' => $currentRank,
            'leaderboard' => $allRankings->take(10),
            'durationSeconds' => $this->getAttemptDuration($attempt),
        ]);
    }


    /**
     * Halaman peringkat umum kuis.
     * Bisa dilihat anggota meskipun belum pernah mengerjakan kuis.
     */
    public function ranking(Activity $activity): View
    {
        abort_unless(
            $activity->type === 'quiz'
            && $activity->status === 'published',
            404
        );

        $leaderboard = $this->buildLeaderboard($activity);

        return view('panglima.quizzes.leaderboard', [
            'activity' => $activity,
            'leaderboard' => $leaderboard->take(10),
            'totalParticipants' => $leaderboard->count(),
        ]);
    }


    /**
     * Membentuk leaderboard berdasarkan nilai terbaik
     * dari seluruh versi kuis.
     *
     * Prioritas:
     * 1. Persentase nilai tertinggi.
     * 2. Waktu pengerjaan tercepat.
     * 3. Waktu penyelesaian lebih awal.
     */
    private function buildLeaderboard(Activity $activity)
    {
        $records = \App\Models\MemberActivityBest::query()
            ->with(['user', 'bestAttempt'])
            ->where('activity_id', $activity->id)
            ->get()
            ->filter(function ($record) {
                return $record->user
                    && $record->bestAttempt
                    && $record->bestAttempt->status === 'completed'
                    && (int) $record->max_score > 0;
            })
            ->map(function ($record) {
                $record->setAttribute(
                    'percentage',
                    ((float) $record->best_score / (float) $record->max_score) * 100
                );

                $record->setAttribute(
                    'duration_seconds',
                    $this->getAttemptDuration($record->bestAttempt)
                );

                return $record;
            });

        // Urutan nilai terbaik:
        // persentase, durasi, lalu waktu penyelesaian.
        $sortRecords = function ($a, $b) {
            $comparison = $b->percentage <=> $a->percentage;

            if ($comparison !== 0) {
                return $comparison;
            }

            $comparison = $a->duration_seconds
                <=> $b->duration_seconds;

            if ($comparison !== 0) {
                return $comparison;
            }

            return $a->bestAttempt->completed_at
                <=> $b->bestAttempt->completed_at;
        };

        // Satu anggota hanya tampil satu kali,
        // dengan hasil terbaik dari seluruh versi.
        return $records
            ->groupBy('user_id')
            ->map(function ($userRecords) use ($sortRecords) {
                return $userRecords
                    ->sort($sortRecords)
                    ->first();
            })
            ->sort($sortRecords)
            ->values();
    }


    /**
     * Menghitung durasi pengerjaan berdasarkan snapshot waktu mulai
     * dan kolom completed_at.
     */
    private function getAttemptDuration(ActivityAttempt $attempt): int
    {
        $startedAt = data_get(
            $attempt->details,
            'started_at'
        );

        if (! $startedAt || ! $attempt->completed_at) {
            return PHP_INT_MAX;
        }

        return max(
            0,
            (int) \Illuminate\Support\Carbon::parse($startedAt)
                ->diffInSeconds($attempt->completed_at)
        );
    }

}
