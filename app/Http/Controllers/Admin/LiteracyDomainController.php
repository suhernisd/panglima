<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiteracyDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiteracyDomainController extends Controller
{
    public function index()
    {
        $domains = LiteracyDomain::withCount('questionTopics')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.literacy-domains.index', compact('domains'));
    }

    public function create()
    {
        return view('admin.literacy-domains.create');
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

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (LiteracyDomain::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        LiteracyDomain::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.literacy-domains.index')
            ->with('success', 'Domain Literasi berhasil ditambahkan.');
    }

    public function edit(LiteracyDomain $literacyDomain)
    {
        return view('admin.literacy-domains.edit', compact('literacyDomain'));
    }

    public function update(Request $request, LiteracyDomain $literacyDomain)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (
            LiteracyDomain::where('slug', $slug)
                ->where('id', '!=', $literacyDomain->id)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $literacyDomain->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.literacy-domains.index')
            ->with('success', 'Domain Literasi berhasil diperbarui.');
    }

    public function destroy(LiteracyDomain $literacyDomain)
    {
        if ($literacyDomain->questionTopics()->exists()) {
            return back()->with(
                'error',
                'Domain tidak dapat dihapus karena masih digunakan oleh topik.'
            );
        }

        $literacyDomain->delete();

        return redirect()
            ->route('admin.literacy-domains.index')
            ->with('success', 'Domain Literasi berhasil dihapus.');
    }
}
