<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIKnowledgeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AIKnowledgeCategoryController extends Controller
{
    public function index()
    {
        $categories = AIKnowledgeCategory::withCount('documents')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.ai-knowledge.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.ai-knowledge.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        AIKnowledgeCategory::create($validated);

        return redirect()
            ->route('admin.ai-knowledge.categories.index')
            ->with('success', 'Kategori pengetahuan berhasil ditambahkan.');
    }

    public function edit(AIKnowledgeCategory $category)
    {
        return view('admin.ai-knowledge.categories.edit', compact('category'));
    }

    public function update(Request $request, AIKnowledgeCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $category->update($validated);

        return redirect()
            ->route('admin.ai-knowledge.categories.index')
            ->with('success', 'Kategori pengetahuan berhasil diperbarui.');
    }

    public function destroy(AIKnowledgeCategory $category)
    {
        if ($category->documents()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih memiliki dokumen pengetahuan.'
            );
        }

        $category->delete();

        return redirect()
            ->route('admin.ai-knowledge.categories.index')
            ->with('success', 'Kategori pengetahuan berhasil dihapus.');
    }
}
