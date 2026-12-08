<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContributionType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContributionTypeController extends Controller
{
    public function index()
    {
        $contributionTypes = ContributionType::withCount('submissions')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        return view(
            'admin.contribution-types.index',
            compact('contributionTypes')
        );
    }

    public function create()
    {
        return view('admin.contribution-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'xp_track' => [
                'required',
                'in:penjelajah,cendekia,ksatria,panglima',
            ],
            'xp_amount' => ['required', 'integer', 'min:0'],
            'xp_amount_with_journal' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'requires_evidence' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (ContributionType::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        ContributionType::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'xp_track' => $validated['xp_track'],
            'xp_amount' => $validated['xp_amount'],
            'xp_amount_with_journal' => $validated['xp_amount_with_journal'],
            'requires_evidence' => $request->boolean('requires_evidence'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.contribution-types.index')
            ->with('success', 'Jenis kontribusi berhasil ditambahkan.');
    }

    public function edit(ContributionType $contributionType)
    {
        return view(
            'admin.contribution-types.edit',
            compact('contributionType')
        );
    }

    public function update(Request $request, ContributionType $contributionType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'xp_track' => [
                'required',
                'in:penjelajah,cendekia,ksatria,panglima',
            ],
            'xp_amount' => ['required', 'integer', 'min:0'],
            'xp_amount_with_journal' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'requires_evidence' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (
            ContributionType::where('slug', $slug)
                ->where('id', '!=', $contributionType->id)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $contributionType->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'xp_track' => $validated['xp_track'],
            'xp_amount' => $validated['xp_amount'],
            'xp_amount_with_journal' => $validated['xp_amount_with_journal'],
            'requires_evidence' => $request->boolean('requires_evidence'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.contribution-types.index')
            ->with('success', 'Jenis kontribusi berhasil diperbarui.');
    }

    public function destroy(ContributionType $contributionType)
    {
        if ($contributionType->submissions()->exists()) {
            return back()->with(
                'error',
                'Jenis kontribusi tidak dapat dihapus karena sudah digunakan dalam pengajuan.'
            );
        }

        $contributionType->delete();

        return redirect()
            ->route('admin.contribution-types.index')
            ->with('success', 'Jenis kontribusi berhasil dihapus.');
    }
}
