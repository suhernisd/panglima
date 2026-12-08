<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionGroup;
use App\Models\QuestionTopic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionGroupController extends Controller
{
    public function index(): View
    {
        $groups = QuestionGroup::with([
            'topic.literacyDomain',
        ])
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        return view('admin.activities.quizzes.question-groups.index', compact('groups'));
    }

    public function create(): View
    {
        $topics = QuestionTopic::with('literacyDomain')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.activities.quizzes.question-groups.create', compact('topics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question_topic_id' => [
                'required',
                'exists:question_topics,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'target_level' => [
                'nullable',
                'string',
                'max:50',
            ],
            'difficulty' => [
                'nullable',
                'string',
                'max:50',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        QuestionGroup::create($validated);

        return redirect()
            ->route('admin.question-groups.index')
            ->with('success', 'Kelompok judul berhasil ditambahkan.');
    }

    public function edit(QuestionGroup $questionGroup): View
    {
        $topics = QuestionTopic::with('literacyDomain')
            ->orderBy('name')
            ->get();

        return view('admin.activities.quizzes.question-groups.edit', compact(
            'questionGroup',
            'topics'
        ));
    }

    public function update(
        Request $request,
        QuestionGroup $questionGroup
    ): RedirectResponse {
        $validated = $request->validate([
            'question_topic_id' => [
                'required',
                'exists:question_topics,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'target_level' => [
                'nullable',
                'string',
                'max:50',
            ],
            'difficulty' => [
                'nullable',
                'string',
                'max:50',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $questionGroup->update($validated);

        return redirect()
            ->route('admin.question-groups.index')
            ->with('success', 'Kelompok judul berhasil diperbarui.');
    }

    public function destroy(
        QuestionGroup $questionGroup
    ): RedirectResponse {
        if ($questionGroup->questions()->exists()) {
            return redirect()
                ->route('admin.question-groups.index')
                ->with(
                    'error',
                    'Kelompok judul tidak dapat dihapus karena masih memiliki soal.'
                );
        }

        $questionGroup->delete();

        return redirect()
            ->route('admin.question-groups.index')
            ->with('success', 'Kelompok judul berhasil dihapus.');
    }
}
