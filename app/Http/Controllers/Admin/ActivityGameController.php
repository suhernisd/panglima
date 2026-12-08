<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\LiteracyDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class ActivityGameController extends Controller
{
    /**
     * Daftar aktivitas Game.
     */
    public function index()
    {
        $games = Activity::with([
            'literacyDomain',
            'gameSetting',
        ])
            ->where('type', 'game')
            ->latest()
            ->paginate(10);

        return view('admin.activities.games.index', compact('games'));
    }

    /**
     * Form tambah Game.
     */
    public function create()
    {
        $domains = LiteracyDomain::orderBy('name')->get();

        return view('admin.activities.games.create', compact('domains'));
    }

    /**
     * Simpan aktivitas Game baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'literacy_domain_id' => [
                'required',
                'exists:literacy_domains,id',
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

            'instructions' => [
                'nullable',
                'string',
            ],

            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'target_level' => [
                'required',
                Rule::in([
                    'all',
                    'penjelajah',
                    'cendekia',
                    'ksatria',
                    'panglima',
                ]),
            ],

            'xp_track' => [
                'required',
                Rule::in([
                    'penjelajah',
                    'cendekia',
                    'ksatria',
                    'panglima',
                ]),
            ],

            'max_score' => [
                'required',
                'integer',
                'min:1',
            ],

            'time_limit_seconds' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'max_attempts' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $coverPath = null;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store(
                'activities',
                'public'
            );
        }

        try {
            $game = DB::transaction(function () use (
                $validated,
                $coverPath
            ) {
                $activity = Activity::create([
                    'literacy_domain_id' => $validated['literacy_domain_id'],
                    'title' => $validated['title'],
                    'slug' => $this->generateSlug($validated['title']),
                    'description' => $validated['description'] ?? null,
                    'instructions' => $validated['instructions'] ?? null,

                    'type' => 'game',

                    'target_level' => $validated['target_level'],
                    'xp_track' => $validated['xp_track'],

                    'scoring_enabled' => true,
                    'max_score' => $validated['max_score'],

                    'time_limit_seconds' => $validated['time_limit_seconds'] ?? null,
                    'max_attempts' => $validated['max_attempts'] ?? null,

                    'version' => 1,
                    'status' => 'draft',
                    'cover' => $coverPath,
                ]);

                $activity->gameSetting()->create([
                    'game_engine' => 'html5',
                    'game_version' => '1.0.0',
                    'entry_file' => 'index.html',
                    'package_status' => 'quarantined',
                ]);

                return $activity;
            });
        } catch (\Throwable $e) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.activities.games.edit', $game)
            ->with(
                'success',
                'Aktivitas Game berhasil dibuat. Silakan lengkapi pengaturan dan paket Game.'
            );
    }

    /**
     * Form edit Game.
     */
    public function edit(Activity $activity)
    {
        abort_unless($activity->type === 'game', 404);

        $activity->load('gameSetting');

        $domains = LiteracyDomain::orderBy('name')->get();

        return view('admin.activities.games.edit', compact(
            'activity',
            'domains'
        ));
    }

    /**
     * Perbarui aktivitas Game.
     */
    public function update(Request $request, Activity $activity)
    {
        abort_unless($activity->type === 'game', 404);

        $validated = $request->validate([
            'literacy_domain_id' => [
                'required',
                'exists:literacy_domains,id',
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

            'instructions' => [
                'nullable',
                'string',
            ],

            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_cover' => [
                'sometimes',
                'boolean',
            ],

            'target_level' => [
                'required',
                Rule::in([
                    'all',
                    'penjelajah',
                    'cendekia',
                    'ksatria',
                    'panglima',
                ]),
            ],

            'xp_track' => [
                'required',
                Rule::in([
                    'penjelajah',
                    'cendekia',
                    'ksatria',
                    'panglima',
                ]),
            ],

            'max_score' => [
                'required',
                'integer',
                'min:1',
            ],

            'time_limit_seconds' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'max_attempts' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $oldCoverPath = $activity->cover;
        $newCoverPath = $oldCoverPath;

        if ($request->hasFile('cover')) {
            $newCoverPath = $request->file('cover')->store(
                'activities',
                'public'
            );
        } elseif ($request->boolean('remove_cover')) {
            $newCoverPath = null;
        }

        try {
            DB::transaction(function () use (
                $activity,
                $validated,
                $newCoverPath
            ) {
                $activity->update([
                    'literacy_domain_id' => $validated['literacy_domain_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'instructions' => $validated['instructions'] ?? null,

                    'target_level' => $validated['target_level'],
                    'xp_track' => $validated['xp_track'],

                    'scoring_enabled' => true,
                    'max_score' => $validated['max_score'],

                    'time_limit_seconds' => $validated['time_limit_seconds'] ?? null,
                    'max_attempts' => $validated['max_attempts'] ?? null,

                    'cover' => $newCoverPath,
                ]);

                // Pastikan pengaturan Game tersedia.
                $activity->gameSetting()->firstOrCreate(
                    ['activity_id' => $activity->id],
                    [
                        'game_engine' => 'html5',
                        'game_version' => '1.0.0',
                        'entry_file' => 'index.html',
                        'package_status' => 'quarantined',
                    ]
                );
            });
        } catch (\Throwable $e) {
            if ($newCoverPath && $newCoverPath !== $oldCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $e;
        }

        if ($oldCoverPath && $oldCoverPath !== $newCoverPath) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()
            ->route('admin.activities.games.index')
            ->with('success', 'Informasi Game berhasil diperbarui.');
    }

    /**
     * Hapus aktivitas Game.
     */
    public function destroy(Activity $activity)
    {
        abort_unless($activity->type === 'game', 404);

        $coverPath = $activity->cover;

        $activity->delete();

        if ($coverPath) {
            Storage::disk('public')->delete($coverPath);
        }

        return redirect()
            ->route('admin.activities.games.index')
            ->with('success', 'Aktivitas Game berhasil dihapus.');
    }

    /**
     * Terbitkan Game.
     *
     * Game hanya boleh diterbitkan setelah paket diperiksa
     * dan dinyatakan approved.
     */

    public function publish(Activity $activity): RedirectResponse
    {
        abort_unless($activity->type === 'game', 404);

        $setting = $activity->gameSetting;

        if (!$setting || !$setting->package_path) {
            return back()->with(
                'error',
                'Game belum dapat diterbitkan. Paket Game belum diunggah.'
            );
        }

        if (
            $setting->package_status !== 'approved' ||
            !$setting->extracted_path ||
            !$setting->entry_file
        ) {
            return back()->with(
                'error',
                'Game belum dapat diterbitkan. Paket harus disetujui dan hasil ekstraksinya harus tersedia.'
            );
        }

        if ($activity->status === 'published') {
            return back()->with(
                'info',
                'Game ini sudah diterbitkan.'
            );
        }

        $activity->update([
            'status' => 'published',
        ]);

        return back()->with(
            'success',
            'Game berhasil diterbitkan dan tersedia di daftar Game PANGLIMA.'
        );
    }




    /**
     * Tarik publikasi Game.
     */
    public function unpublish(Activity $activity): RedirectResponse
    {
        abort_unless($activity->type === 'game', 404);

        if ($activity->status !== 'published') {
            return back()->with('info', 'Game ini belum diterbitkan.');
        }

        $activity->update([
            'status' => 'draft',
        ]);

        return back()->with(
            'success',
            'Publikasi Game berhasil ditarik.'
        );
    }

    /**
     * Membuat slug unik.
     */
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
}
