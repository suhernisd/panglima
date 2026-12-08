<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiteracyDomain;
use App\Models\QuestionTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuestionTopicController extends Controller
{
    /**
     * Daftar topik literasi.
     */
    public function index()
    {
        $topics = QuestionTopic::with('literacyDomain')
            ->withCount('groups')
            ->latest()
            ->paginate(10);

        return view('admin.activities.quizzes.question-topics.index', compact('topics'));
    }

    /**
     * Form tambah topik.
     */
    public function create()
    {
        $literacyDomains = LiteracyDomain::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view(
            'admin.activities.quizzes.question-topics.create',
            compact('literacyDomains')
        );
    }

    /**
     * Simpan topik baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'literacy_domain_id' => [
                'required',
                'exists:literacy_domains,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $slug = Str::slug($validated['name']);

        $baseSlug = $slug;
        $counter = 1;

        while (
            QuestionTopic::where(
                'literacy_domain_id',
                $validated['literacy_domain_id']
            )->where('slug', $slug)->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        QuestionTopic::create([
            'literacy_domain_id' => $validated['literacy_domain_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.activities.quizzes.question-topics.index')
            ->with('success', 'Topik literasi berhasil ditambahkan.');
    }

    /**
     * Form edit topik.
     */
    public function edit(QuestionTopic $questionTopic)
    {
        $literacyDomains = LiteracyDomain::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view(
            'admin.activities.quizzes.question-topics.edit',
            compact('questionTopic', 'literacyDomains')
        );
    }

    /**
     * Perbarui topik.
     */
    public function update(
        Request $request,
        QuestionTopic $questionTopic
    ) {
        $validated = $request->validate([
            'literacy_domain_id' => [
                'required',
                'exists:literacy_domains,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $slug = $questionTopic->slug;

        if ($questionTopic->name !== $validated['name']) {
            $slug = Str::slug($validated['name']);

            $baseSlug = $slug;
            $counter = 1;

            while (
                QuestionTopic::where(
                    'literacy_domain_id',
                    $validated['literacy_domain_id']
                )
                    ->where('slug', $slug)
                    ->where('id', '!=', $questionTopic->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
        } elseif (
            $questionTopic->literacy_domain_id != $validated['literacy_domain_id']
            && QuestionTopic::where(
                'literacy_domain_id',
                $validated['literacy_domain_id']
            )->where('slug', $slug)
                ->where('id', '!=', $questionTopic->id)
                ->exists()
        ) {
            $baseSlug = $slug;
            $counter = 1;

            do {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            } while (
                QuestionTopic::where(
                    'literacy_domain_id',
                    $validated['literacy_domain_id']
                )->where('slug', $slug)->exists()
            );
        }

        $questionTopic->update([
            'literacy_domain_id' => $validated['literacy_domain_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.activities.quizzes.question-topics.index')
            ->with('success', 'Topik literasi berhasil diperbarui.');
    }

    /**
     * Hapus topik.
     */
    public function destroy(QuestionTopic $questionTopic)
    {
        if ($questionTopic->groups()->exists()) {
            return redirect()
                ->route('admin.activities.quizzes.question-topics.index')
                ->with(
                    'error',
                    'Topik tidak dapat dihapus karena masih memiliki kelompok judul.'
                );
        }

        $questionTopic->delete();

        return redirect()
            ->route('admin.activities.quizzes.question-topics.index')
            ->with('success', 'Topik literasi berhasil dihapus.');
    }
}
