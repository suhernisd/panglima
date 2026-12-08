<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CommunityController extends Controller
{
    /**
     * Halaman beranda komunitas.
     */
    public function index()
    {
        $posts = Post::query()
            ->where('status', 'published')
            ->with([
                'user',
                'media',
            ])
            ->withCount('likes')
            ->latest()
            ->paginate(10);

        return view('panglima.community.index', compact('posts'));
    }

    /**
     * Form membuat postingan.
     */
    public function create()
    {
        return view('panglima.community.create');
    }

    /**
     * Menyimpan postingan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $photos = $request->file('photos', []);

        if (blank($validated['body'] ?? null) && empty($photos)) {
            throw ValidationException::withMessages([
                'body' => 'Tuliskan sesuatu atau tambahkan foto sebelum memposting.',
            ]);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $photos,
                &$storedPaths
            ) {
                $post = Post::create([
                    'user_id' => auth()->id(),
                    'body' => $validated['body'] ?? null,
                    'status' => 'published',
                ]);

                foreach ($photos as $index => $photo) {
                    $path = $photo->store('posts', 'public');

                    $storedPaths[] = $path;

                    $post->media()->create([
                        'file_path' => $path,
                        'file_type' => 'image',
                        'original_name' => $photo->getClientOriginalName(),
                        'file_size' => $photo->getSize(),
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        /*return redirect()
            ->route('panglima.home')
            ->with('success', 'Postingan berhasil dibagikan.');
            }*/

        return back()->with('success', 'Postingan berhasil dibagikan.');
    }
    
    /**
     * Detail postingan.
     */
    public function show(Post $post)
    {
        abort_unless(
            $post->status === 'published' ||
            $post->user_id === auth()->id(),
            404
        );

        $post->load([
            'user',
            'media',
            'comments.user',
            'comments.replies.user',
        ]);

        $post->loadCount('likes');

        $isLiked = $post->likes()
            ->where('user_id', auth()->id())
            ->exists();

        return view('panglima.community.show', compact(
            'post',
            'isLiked'
        ));
    }

    /**
     * Form edit postingan milik anggota.
     */
    public function edit(Post $post)
    {
        $this->authorizePostOwner($post);

        return view('panglima.community.edit', compact('post'));
    }

    /**
     * Memperbarui postingan.
     *
     * Foto lama dapat dipertahankan, dihapus, atau ditambah.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorizePostOwner($post);

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'remove_media' => ['nullable', 'array'],
            'remove_media.*' => ['integer'],
        ]);

        $removeIds = $validated['remove_media'] ?? [];
        $newPhotos = $request->file('photos', []);

        $mediaToRemove = $post->media()
            ->whereIn('id', $removeIds)
            ->get();

        $remainingCount = $post->media()->count()
            - $mediaToRemove->count()
            + count($newPhotos);

        if ($remainingCount > 5) {
            throw ValidationException::withMessages([
                'photos' => 'Maksimal 5 foto untuk setiap postingan.',
            ]);
        }

        if (
            blank($validated['body'] ?? null) &&
            $remainingCount === 0
        ) {
            throw ValidationException::withMessages([
                'body' => 'Postingan harus memiliki teks atau minimal satu foto.',
            ]);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $post,
                $validated,
                $mediaToRemove,
                $newPhotos,
                &$storedPaths
            ) {
                $post->update([
                    'body' => $validated['body'] ?? null,
                ]);

                foreach ($mediaToRemove as $media) {
                    $media->delete();
                }

                $nextSortOrder = (int) $post->media()
                    ->max('sort_order') + 1;

                foreach ($newPhotos as $index => $photo) {
                    $path = $photo->store('posts', 'public');

                    $storedPaths[] = $path;

                    $post->media()->create([
                        'file_path' => $path,
                        'file_type' => 'image',
                        'original_name' => $photo->getClientOriginalName(),
                        'file_size' => $photo->getSize(),
                        'sort_order' => $nextSortOrder + $index,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        foreach ($mediaToRemove as $media) {
            Storage::disk('public')->delete($media->file_path);
        }

        return redirect()
            ->route('panglima.community.show', $post)
            ->with('success', 'Postingan berhasil diperbarui.');
    }

    /**
     * Menghapus postingan milik anggota.
     */
    public function destroy(Post $post)
    {
        $this->authorizePostOwner($post);

        $post->delete();

        return redirect()
            ->route('panglima.community.index')
            ->with('success', 'Postingan berhasil dihapus.');
    }

    /**
     * Memastikan postingan milik anggota yang sedang login.
     */
    private function authorizePostOwner(Post $post): void
    {
        abort_unless(
            $post->user_id === auth()->id(),
            403,
            'Anda tidak memiliki akses untuk mengelola postingan ini.'
        );
    }
}
