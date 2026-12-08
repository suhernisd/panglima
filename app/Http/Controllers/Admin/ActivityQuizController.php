<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityQuestion;
use App\Models\LiteracyDomain;
use App\Models\QuestionGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;

class ActivityQuizController extends Controller
{
    public function index()
    {
        $quizzes = Activity::with('literacyDomain')
            ->withCount([
                'bankQuestions as questions_count',
            ])
            ->where('type', 'quiz')
            ->latest()
            ->paginate(10);

        return view('admin.activities.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $domains = LiteracyDomain::orderBy('name')->get();

        return view('admin.activities.quizzes.create', compact('domains'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'literacy_domain_id' => [
                'required',
                'exists:literacy_domains,id',
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],

            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'target_level' => [
                'required',
                Rule::in(['all', 'penjelajah', 'cendekia', 'ksatria', 'panglima']),
            ],

            'xp_track' => [
                'required',
                Rule::in(['penjelajah', 'cendekia', 'ksatria', 'panglima']),
            ],

            'question_limit' => [
                'required',
                'integer',
                'min:1',
            ],

            'question_selection_method' => [
                'sometimes',
                Rule::in(['automatic', 'manual']),
            ],

            'scoring_enabled' => ['sometimes', 'boolean'],
            'max_score' => ['nullable', 'integer', 'min:1'],
            'time_limit_seconds' => ['nullable', 'integer', 'min:1'],
            'max_attempts' => ['nullable', 'integer', 'min:1'],
            'shuffle_questions' => ['sometimes', 'boolean'],
            'shuffle_options' => ['sometimes', 'boolean'],

            'question_group_ids' => ['sometimes', 'array'],
            'question_group_ids.*' => [
                'integer',
                'distinct',
                'exists:question_groups,id',
            ],

            'group_question_limits' => ['sometimes', 'array'],
            'group_question_limits.*' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $groupIds = $validated['question_group_ids'] ?? [];
        $method = $validated['question_selection_method'] ?? 'automatic';

        // Upload cover jika ada.
        $coverPath = null;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store(
                'activities',
                'public'
            );
        }

        try {
            $quiz = DB::transaction(function () use (
                $validated,
                $groupIds,
                $method,
                $coverPath
            ) {
                $activity = Activity::create([
                    'literacy_domain_id' => $validated['literacy_domain_id'],
                    'title' => $validated['title'],
                    'slug' => $this->generateSlug($validated['title']),
                    'description' => $validated['description'] ?? null,
                    'instructions' => $validated['instructions'] ?? null,
                    'type' => 'quiz',
                    'target_level' => $validated['target_level'],
                    'xp_track' => $validated['xp_track'],
                    'version' => 1,
                    'status' => 'draft',
                    'cover' => $coverPath,
                ]);

                $activity->quizSetting()->create([
                    'question_limit' => $validated['question_limit'],
                    'question_selection_method' => $method,
                    'scoring_enabled' => $validated['scoring_enabled'] ?? true,
                    'max_score' => $validated['max_score'] ?? 100,
                    'time_limit_seconds' => $validated['time_limit_seconds'] ?? null,
                    'max_attempts' => $validated['max_attempts'] ?? null,
                    'shuffle_questions' => $validated['shuffle_questions'] ?? false,
                    'shuffle_options' => $validated['shuffle_options'] ?? false,
                ]);

                // Kelompok soal boleh ditambahkan setelah kuis dibuat.
                if (! empty($groupIds)) {
                    $this->syncQuestionGroups(
                        $activity,
                        (int) $validated['literacy_domain_id'],
                        $groupIds,
                        (int) $validated['question_limit'],
                        $method,
                        $validated['group_question_limits'] ?? []
                    );
                }

                return $activity;
            });
        } catch (\Throwable $e) {
            // Bersihkan file jika transaksi database gagal.
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.activities.quizzes.edit', $quiz)
            ->with('success', 'Kuis berhasil dibuat. Silakan periksa pengaturan dan kelompok soalnya.');
    }

    
    public function edit(Activity $activity)
    {
        abort_unless($activity->type === 'quiz', 404);

        $activity->load([
            'quizSetting',
            'bankQuestions.options',
        ]);

        $domains = LiteracyDomain::orderBy('name')->get();

        $selectedQuestionGroupIds = DB::table('activity_question_group_assignments')
            ->where('activity_id', $activity->id)
            ->pluck('question_group_id')
            ->toArray();

        $groupQuestionLimits = DB::table('activity_question_group_assignments')
            ->where('activity_id', $activity->id)
            ->pluck('question_limit', 'question_group_id')
            ->toArray();

        $questionGroups = QuestionGroup::with('topic')
            ->withCount([
                'questions as active_questions_count' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->where('is_active', true)
            ->whereHas('topic', function ($query) use ($activity) {
                $query->where('literacy_domain_id', $activity->literacy_domain_id)
                    ->where('is_active', true);
            })
            ->orderBy('title')
            ->get();

        return view('admin.activities.quizzes.edit', compact(
            'activity',
            'domains',
            'questionGroups',
            'selectedQuestionGroupIds',
            'groupQuestionLimits'
        ));
    }

    public function update(Request $request, Activity $activity)
    {
        abort_unless($activity->type === 'quiz', 404);

        $validated = $request->validate([
            'literacy_domain_id' => [
                'required',
                'exists:literacy_domains,id',
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],

            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_cover' => ['sometimes', 'boolean'],

            'target_level' => [
                'required',
                Rule::in(['all', 'penjelajah', 'cendekia', 'ksatria', 'panglima']),
            ],

            'xp_track' => [
                'required',
                Rule::in(['penjelajah', 'cendekia', 'ksatria', 'panglima']),
            ],

            'question_limit' => [
                'required',
                'integer',
                'min:1',
            ],

            'question_selection_method' => [
                'sometimes',
                Rule::in(['automatic', 'manual']),
            ],

            'scoring_enabled' => ['sometimes', 'boolean'],
            'max_score' => ['nullable', 'integer', 'min:1'],
            'time_limit_seconds' => ['nullable', 'integer', 'min:1'],
            'max_attempts' => ['nullable', 'integer', 'min:1'],
            'shuffle_questions' => ['sometimes', 'boolean'],
            'shuffle_options' => ['sometimes', 'boolean'],

            'question_group_ids' => ['sometimes', 'array'],
            'question_group_ids.*' => [
                'integer',
                'distinct',
                'exists:question_groups,id',
            ],

            'group_question_limits' => ['sometimes', 'array'],
            'group_question_limits.*' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $currentGroupIds = DB::table('activity_question_group_assignments')
            ->where('activity_id', $activity->id)
            ->pluck('question_group_id')
            ->toArray();

        // Jika field kelompok soal tidak dikirim, pertahankan pilihan sebelumnya.
        $groupIds = array_key_exists('question_group_ids', $validated)
            ? $validated['question_group_ids']
            : $currentGroupIds;

        $method = $validated['question_selection_method']
            ?? $activity->quizSetting?->question_selection_method
            ?? 'automatic';

        // Simpan path cover lama.
        $oldCoverPath = $activity->cover;
        $newCoverPath = $oldCoverPath;

        // Jika mengunggah cover baru, file baru menggantikan cover lama.
        if ($request->hasFile('cover')) {
            $newCoverPath = $request->file('cover')->store(
                'activities',
                'public'
            );
        } elseif ($request->boolean('remove_cover')) {
            // Hapus cover jika tidak ada upload baru dan checkbox dicentang.
            $newCoverPath = null;
        }

        try {
            DB::transaction(function () use (
                $activity,
                $validated,
                $groupIds,
                $method,
                $request,
                $newCoverPath
            ) {
                $activity->update([
                    'literacy_domain_id' => $validated['literacy_domain_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'instructions' => $validated['instructions'] ?? null,
                    'target_level' => $validated['target_level'],
                    'xp_track' => $validated['xp_track'],
                    'cover' => $newCoverPath,
                ]);

                $existingSetting = $activity->quizSetting()->first();

                $activity->quizSetting()->updateOrCreate(
                    ['activity_id' => $activity->id],
                    [
                        'question_limit' => $validated['question_limit'],
                        'question_selection_method' => $method,
                        'scoring_enabled' => $validated['scoring_enabled']
                            ?? $existingSetting?->scoring_enabled
                            ?? true,
                        'max_score' => $validated['max_score']
                            ?? $existingSetting?->max_score
                            ?? 100,
                        'time_limit_seconds' => $validated['time_limit_seconds'] ?? null,
                        'max_attempts' => $validated['max_attempts'] ?? null,
                        'shuffle_questions' => $validated['shuffle_questions'] ?? false,
                        'shuffle_options' => $validated['shuffle_options'] ?? false,
                    ]
                );

                // Sinkronisasi hanya dilakukan jika kelompok memang sudah dipilih
                // atau form secara eksplisit mengirim pilihan kelompok.
                if (! empty($groupIds) || $request->exists('question_group_ids')) {
                    $this->syncQuestionGroups(
                        $activity,
                        (int) $validated['literacy_domain_id'],
                        $groupIds,
                        (int) $validated['question_limit'],
                        $method,
                        $validated['group_question_limits'] ?? []
                    );
                }
            });
        } catch (\Throwable $e) {
            // Jika transaksi gagal, hapus cover baru agar tidak menjadi file yatim.
            if ($newCoverPath && $newCoverPath !== $oldCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $e;
        }

        // Hapus cover lama setelah database berhasil diperbarui.
        if ($oldCoverPath && $oldCoverPath !== $newCoverPath) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()
            ->route('admin.activities.quizzes.index')
            ->with('success', 'Informasi dan pengaturan kuis berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        abort_unless($activity->type === 'quiz', 404);

        $activity->delete();

        return redirect()
            ->route('admin.activities.quizzes.index')
            ->with('success', 'Kuis berhasil dihapus.');
    }

    /**
     * Sinkronisasi kelompok soal dan seluruh soal aktif ke dalam kuis.
     *
     * question_limit pada quiz setting = total soal per percobaan.
     * question_limit pada pivot kelompok = jatah kelompok untuk metode manual.
     */
    private function syncQuestionGroups(
        Activity $activity,
        int $domainId,
        array $groupIds,
        int $questionLimit,
        string $method,
        array $groupQuestionLimits = []
    ): void {
        $groupIds = collect($groupIds)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if (empty($groupIds)) {
            throw ValidationException::withMessages([
                'question_group_ids' => 'Pilih minimal satu kelompok soal untuk kuis ini.',
            ]);
        }

        $groups = QuestionGroup::withCount([
            'questions as active_questions_count' => function ($query) {
                $query->where('is_active', true);
            },
        ])
            ->whereIn('id', $groupIds)
            ->where('is_active', true)
            ->whereHas('topic', function ($query) use ($domainId) {
                $query->where('literacy_domain_id', $domainId)
                    ->where('is_active', true);
            })
            ->orderBy('id')
            ->get();

        if ($groups->count() !== count($groupIds)) {
            throw ValidationException::withMessages([
                'question_group_ids' => 'Kelompok soal tidak valid, tidak aktif, atau berasal dari domain literasi yang berbeda.',
            ]);
        }

        $totalAvailable = (int) $groups->sum('active_questions_count');

        if ($questionLimit > $totalAvailable) {
            throw ValidationException::withMessages([
                'question_limit' => 'Jumlah soal kuis melebihi jumlah soal aktif yang tersedia. Saat ini tersedia '
                    . $totalAvailable . ' soal.',
            ]);
        }

        $quotas = [];

        if ($method === 'manual') {
            $totalQuota = 0;

            foreach ($groups as $group) {
                $quota = (int) ($groupQuestionLimits[$group->id] ?? -1);

                if ($quota < 0) {
                    throw ValidationException::withMessages([
                        'group_question_limits' => 'Isi jatah soal untuk setiap kelompok yang dipilih.',
                    ]);
                }

                if ($quota > $group->active_questions_count) {
                    throw ValidationException::withMessages([
                        'group_question_limits' => 'Jatah soal kelompok "' . $group->title
                            . '" melebihi jumlah soal aktif yang tersedia.',
                    ]);
                }

                $quotas[$group->id] = $quota;
                $totalQuota += $quota;
            }

            if ($totalQuota !== $questionLimit) {
                throw ValidationException::withMessages([
                    'group_question_limits' => 'Jumlah seluruh jatah kelompok harus sama dengan total soal kuis ('
                        . $questionLimit . ' soal). Saat ini jumlahnya ' . $totalQuota . ' soal.',
                ]);
            }
        }

        $questionIds = [];

        foreach ($groups as $group) {
            $ids = ActivityQuestion::where('question_group_id', $group->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->pluck('id')
                ->all();

            $questionIds = array_merge($questionIds, $ids);
        }

        DB::table('activity_question_group_assignments')
            ->where('activity_id', $activity->id)
            ->delete();

        DB::table('activity_question_assignments')
            ->where('activity_id', $activity->id)
            ->delete();

        $now = now();

        foreach ($groups as $group) {
            DB::table('activity_question_group_assignments')->insert([
                'activity_id' => $activity->id,
                'question_group_id' => $group->id,
                'question_limit' => $method === 'manual'
                    ? $quotas[$group->id]
                    : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($questionIds as $index => $questionId) {
            DB::table('activity_question_assignments')->insert([
                'activity_id' => $activity->id,
                'activity_question_id' => $questionId,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function generateSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (Activity::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function publish(Activity $activity): RedirectResponse
    {
        if ($activity->type !== 'quiz') {
            abort(404);
        }

        if ($activity->status === 'published') {
            return back()->with('info', 'Kuis ini sudah diterbitkan.');
        }

        $activity->update([
            'status' => 'published',
        ]);

        return back()->with('success', 'Kuis berhasil diterbitkan dan sekarang dapat diakses anggota.');
    }

    public function unpublish(Activity $activity): RedirectResponse
    {
        if ($activity->type !== 'quiz') {
            abort(404);
        }

        if ($activity->status !== 'published') {
            return back()->with('info', 'Kuis ini belum diterbitkan.');
        }

        $activity->update([
            'status' => 'draft',
        ]);

        return back()->with(
            'success',
            'Publikasi kuis berhasil ditarik. Kuis tidak lagi tersedia bagi anggota.'
        );
    }


}
