<?php

namespace App\Http\Controllers;

use App\Models\LiteraryWork;
use App\Services\ContentInteractionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ContentInteractionController extends Controller
{
    /**
     * Menentukan jenis konten yang didukung.
     */
    private function resolveContent(string $type, int $id): Model
    {
        $models = [
            'literary-work' => LiteraryWork::class,
        ];

        if (!isset($models[$type])) {
            abort(404, 'Konten tidak ditemukan.');
        }

        $content = $models[$type]::findOrFail($id);

        if (
            $content instanceof LiteraryWork &&
            $content->status !== 'approved'
        ) {
            abort(404, 'Konten tidak ditemukan.');
        }

        return $content;
    }

    /**
     * Like dan batal like.
     */
    public function toggleLike(
        Request $request,
        string $type,
        int $id,
        ContentInteractionService $service
    ) {
        $content = $this->resolveContent($type, $id);

        $isLiked = $service->toggleLike($content);

        $message = $isLiked
            ? 'Konten berhasil disukai.'
            : 'Like berhasil dibatalkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_liked' => $isLiked,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Simpan dan batal simpan favorit.
     */
    public function toggleFavorite(
        Request $request,
        string $type,
        int $id,
        ContentInteractionService $service
    ) {
        $content = $this->resolveContent($type, $id);

        $isFavorited = $service->toggleFavorite($content);

        $message = $isFavorited
            ? 'Konten berhasil disimpan ke favorit.'
            : 'Konten dihapus dari favorit.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_favorited' => $isFavorited,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Menambahkan komentar atau balasan.
     */
    public function storeComment(
        Request $request,
        string $type,
        int $id,
        ContentInteractionService $service
    ) {
        $content = $this->resolveContent($type, $id);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $comment = $service->storeComment($content, $validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dikirim.',
                'comment' => [
                    'id' => $comment->id,
                    'parent_id' => $comment->parent_id,
                    'body' => $comment->body,
                    'user_name' => $comment->user->name ?? 'Anggota PANGLIMA',
                    'created_at_human' => $comment->created_at->diffForHumans(),
                ],
            ]);
        }

        return back()->with('success', 'Komentar berhasil dikirim.');
    }
}
