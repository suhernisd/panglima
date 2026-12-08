<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityAttempt;
use App\Services\XpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\MemberActivityBest;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class MemberGameController extends Controller
{
    public function index()
    {
        $games = Activity::with(['literacyDomain', 'gameSetting'])
            ->where('type', 'game')
            ->where('status', 'published')
            ->whereHas('gameSetting', function ($query) {
                $query->where('package_status', 'approved')
                    ->whereNotNull('extracted_path');
            })
            ->latest()
            ->paginate(12);

        return view('panglima.games.index', compact('games'));
    }

    public function start(Request $request, Activity $activity)
    {
        abort_unless(
            $activity->type === 'game' &&
            $activity->status === 'published',
            404
        );

        $setting = $activity->gameSetting;

        abort_unless(
            $setting &&
            $setting->package_status === 'approved' &&
            $setting->extracted_path,
            404,
            'Paket Game belum siap dimainkan.'
        );

        $attempt = DB::transaction(function () use ($request, $activity) {
            $existing = ActivityAttempt::where('user_id', $request->user()->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return ActivityAttempt::create([
                'user_id' => $request->user()->id,
                'activity_id' => $activity->id,
                'activity_version' => $activity->version,
                'score' => 0,
                'max_score' => (int) $activity->max_score,
                'xp_delta' => 0,
                'status' => 'in_progress',
                'details' => [
                    'game_token' => (string) Str::uuid(),
                    'started_at' => now()->toISOString(),
                ],
            ]);
        });

        return redirect()->route('panglima.games.play', [
            'activity' => $activity->slug,
            'attempt' => $attempt->id,
        ]);
    }

    public function play(
        Request $request,
        Activity $activity,
        ActivityAttempt $attempt
    ) {
        abort_unless(
            $attempt->user_id === $request->user()->id &&
            $attempt->activity_id === $activity->id &&
            $attempt->status === 'in_progress',
            404
        );

        abort_unless(
            $activity->type === 'game' &&
            $activity->status === 'published',
            404
        );

        abort_unless(
            $activity->gameSetting?->package_status === 'approved' &&
            $activity->gameSetting?->extracted_path,
            404
        );

        return view('panglima.games.play', compact(
            'activity',
            'attempt'
        ));
    }


    /**
     * Menampilkan hasil game dan leaderboard.
     */
    public function result(
        Activity $activity,
        ActivityAttempt $attempt
    ): View {
        abort_unless(
            $activity->type === 'game'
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

        // Leaderboard seluruh versi game.
        $allRankings = $this->buildLeaderboard($activity);

        // Cari posisi anggota yang sedang melihat hasil.
        $rankIndex = $allRankings->search(
            fn ($record) =>
                (int) $record->user_id === (int) $attempt->user_id
        );

        $currentRank = $rankIndex === false
            ? null
            : $rankIndex + 1;

        return view('panglima.games.result', [
            'activity' => $activity,
            'attempt' => $attempt,
            'currentRank' => $currentRank,
            'leaderboard' => $allRankings->take(10),
            'durationSeconds' => $this->getAttemptDuration($attempt),
        ]);
    }


    /**
     * Membentuk leaderboard berdasarkan nilai terbaik
     * dari seluruh versi game.
     *
     * Prioritas:
     * 1. Persentase nilai tertinggi.
     * 2. Waktu pengerjaan tercepat.
     * 3. Waktu penyelesaian lebih awal.
     */
    private function buildLeaderboard(Activity $activity)
    {
        $records = MemberActivityBest::query()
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
     * Menghitung durasi pengerjaan game.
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




    public function submit(
        Request $request,
        Activity $activity,
        ActivityAttempt $attempt,
        XpService $xpService
    ) {
        abort_unless(
            $attempt->user_id === $request->user()->id &&
            $attempt->activity_id === $activity->id,
            404
        );

        $validated = $request->validate([
            'answers' => ['required', 'array', 'max:30'],
            'answers.*.id' => ['required', 'integer', 'distinct'],
            'answers.*.category' => [
                'required',
                'string',
                'in:organic,recyclable,hazard,residual',
            ],
        ]);

        /*
         * Validasi skor server akan ditambahkan setelah
         * bank objek Game dan format jawaban ditetapkan.
         *
         * Jangan menerima skor dari browser sebagai skor final.
         */
        abort(422, 'Validasi hasil Game belum dikonfigurasi.');
    }


    public function receiveResult(
        Request $request,
        Activity $activity,
        ActivityAttempt $attempt,
        XpService $xpService
    ) {
        abort_unless(
            (int) $attempt->user_id === (int) $request->user()->id
            && (int) $attempt->activity_id === (int) $activity->id,
            404
        );

        abort_unless(
            $attempt->status === 'in_progress',
            409,
            'Percobaan Game sudah diselesaikan atau tidak aktif.'
        );

        abort_unless(
            $activity->type === 'game'
            && $activity->status === 'published',
            404
        );

        // Verifikasi token sesi Game.
        $oldDetails = $attempt->details ?? [];

        $expectedToken = (string) data_get(
            $oldDetails,
            'game_token',
            ''
        );

        $providedToken = (string) $request->input('game_token', '');

        abort_unless(
            $expectedToken !== ''
            && $providedToken !== ''
            && hash_equals($expectedToken, $providedToken),
            403
        );

        $validated = $request->validate([
            'result' => ['required', 'array'],
            'result.outcome' => ['required', 'in:win,loss'],
            'result.score' => ['required', 'integer', 'min:0'],
            'result.completed_items' => ['required', 'integer', 'min:0', 'max:20'],
            'result.total_items' => ['required', 'integer', 'in:20'],
            'result.mistakes' => ['required', 'integer', 'min:0', 'max:3'],
            'result.failed_item' => ['nullable', 'array'],
        ]);

        $gameResult = $validated['result'];

        // Pilah Sampah: 5 poin untuk setiap jawaban benar.
        $expectedScore = (int) $gameResult['completed_items'] * 5;

        abort_unless(
            (int) $gameResult['score'] === $expectedScore,
            422,
            'Perhitungan skor Game tidak sesuai.'
        );

        // Menang harus berhasil memilah 20 sampah.
        $expectedOutcome = (int) $gameResult['completed_items'] >= 20
            ? 'win'
            : 'loss';

        abort_unless(
            $gameResult['outcome'] === $expectedOutcome,
            422,
            'Status hasil Game tidak sesuai dengan jumlah jawaban benar.'
        );

        $score = $expectedScore;

        // Pertahankan token dan waktu mulai untuk kebutuhan riwayat.
        $details = array_merge($oldDetails, [
            'outcome' => $gameResult['outcome'],
            'completed_items' => (int) $gameResult['completed_items'],
            'total_items' => 20,
            'mistakes' => (int) $gameResult['mistakes'],
            'failed_item' => $gameResult['failed_item'] ?? null,
            'game_result' => $gameResult,
        ]);

        $completedAttempt = $xpService->completeGameAttempt(
            $request->user(),
            $activity,
            $attempt,
            $score,
            $details
        );

        return response()->json([
            'received' => true,
            'completed' => true,
            'message' => 'Hasil Game berhasil disimpan.',
            'redirect_url' => route('panglima.games.result', [
                'activity' => $activity->slug,
                'attempt' => $completedAttempt->id,
            ]),
        ]);
    }

}
