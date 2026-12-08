<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityQuestion;
use App\Models\QuestionGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuestionBankController extends Controller
{

    /**
     * Halaman utama Bank Soal.
     */
    public function landing(): View
    {
        $questionGroups = QuestionGroup::withCount('questions')
            ->orderBy('title')
            ->paginate(10);

        return view('admin.activities.quizzes.question-bank.index', compact(
            'questionGroups'
        ));
    }

    /**
     * Daftar soal dalam kelompok judul.
     */

    public function index(QuestionGroup $questionGroup): View
    {
        $questions = $questionGroup->questions()
            ->with('options')
            ->orderBy('sort_order')
            ->paginate(10);

        return view('admin.activities.quizzes.question-bank.questions.index', compact(
            'questionGroup',
            'questions'
        ));
    }

    /**
     * Form tambah soal.
     */
    public function create(QuestionGroup $questionGroup): View
    {
        return view('admin.activities.quizzes.question-bank.questions.create', compact(
            'questionGroup'
        ));
    }

    /**
     * Simpan soal baru.
     */
    public function store(
        Request $request,
        QuestionGroup $questionGroup
    ): RedirectResponse {
        $validated = $this->validateQuestion($request);

        DB::transaction(function () use (
            $validated,
            $questionGroup
        ) {
            $question = $questionGroup->questions()->create([
                'question' => $validated['question'],
                'question_type' => $validated['question_type'],
                'points' => $validated['points'],
                'explanation' => $validated['explanation'] ?? null,
                'sort_order' => $validated['sort_order'] ?? 0,
                'is_active' => $validated['is_active'],
            ]);

            if ($validated['question_type'] === 'single_choice') {
                foreach ($validated['options'] as $index => $option) {
                    $question->options()->create([
                        'option_text' => $option['option_text'],
                        'is_correct' => isset($option['is_correct']),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.question-groups.questions.index', $questionGroup)
            ->with('success', 'Soal berhasil ditambahkan ke Bank Soal.');
    }

    /**
     * Form edit soal.
     */
    public function edit(
        QuestionGroup $questionGroup,
        ActivityQuestion $question
    ): View {
        $this->ensureQuestionBelongsToGroup($questionGroup, $question);

        $question->load('options');

        return view('admin.activities.quizzes.question-bank.questions.edit', compact(
            'questionGroup',
            'question'
        ));
    }

    /**
     * Perbarui soal.
     */
    public function update(
        Request $request,
        QuestionGroup $questionGroup,
        ActivityQuestion $question
    ): RedirectResponse {
        $this->ensureQuestionBelongsToGroup(
            $questionGroup,
            $question
        );

        $validated = $this->validateQuestion($request);

        DB::transaction(function () use (
            $validated,
            $question
        ) {
            $question->update([
                'question' => $validated['question'],
                'question_type' => $validated['question_type'],
                'points' => $validated['points'],
                'explanation' => $validated['explanation'] ?? null,
                'sort_order' => $validated['sort_order'] ?? 0,
                'is_active' => $validated['is_active'],
            ]);

            $question->options()->delete();

            if ($validated['question_type'] === 'single_choice') {
                foreach ($validated['options'] as $index => $option) {
                    $question->options()->create([
                        'option_text' => $option['option_text'],
                        'is_correct' => isset($option['is_correct']),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.question-groups.questions.index', $questionGroup)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Hapus soal.
     */
    public function destroy(
        QuestionGroup $questionGroup,
        ActivityQuestion $question
    ): RedirectResponse {
        $this->ensureQuestionBelongsToGroup(
            $questionGroup,
            $question
        );

        if ($question->activities()->exists()) {
            return redirect()
                ->route('admin.question-groups.index', $questionGroup)
                ->with(
                    'error',
                    'Soal tidak dapat dihapus karena sudah digunakan dalam paket kuis.'
                );
        }

        $question->delete();

        return redirect()
            ->route('admin.question-groups.index', $questionGroup)
            ->with('success', 'Soal berhasil dihapus.');
    }

    /**
     * Validasi input soal.
     */
    private function validateQuestion(Request $request): array
    {
        $validated = $request->validate([
            'question' => [
                'required',
                'string',
            ],
            'question_type' => [
                'required',
                'in:single_choice',
            ],
            'points' => [
                'required',
                'integer',
                'min:1',
            ],
            'explanation' => [
                'nullable',
                'string',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
            'options' => [
                'required_if:question_type,single_choice',
                'array',
                'min:2',
            ],
            'options.*.option_text' => [
                'required',
                'string',
                'max:1000',
            ],
            'options.*.is_correct' => [
                'sometimes',
                'boolean',
            ],
        ]);

        if ($validated['question_type'] === 'single_choice') {
            $correctCount = collect($validated['options'])
                ->filter(fn ($option) => !empty($option['is_correct']))
                ->count();

            if ($correctCount !== 1) {
                throw ValidationException::withMessages([
                    'options' => 'Pilih tepat satu jawaban yang benar.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * Pastikan soal benar-benar milik kelompok judul tersebut.
     */
    private function ensureQuestionBelongsToGroup(
        QuestionGroup $questionGroup,
        ActivityQuestion $question
    ): void {
        abort_unless(
            (int) $question->question_group_id === (int) $questionGroup->id,
            404
        );
    }
}
