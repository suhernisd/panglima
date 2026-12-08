<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LiteraryWork;
use App\Models\Comment;
use App\Models\ForumTopic;
use App\Models\Post;
use App\Services\ContentInteractionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContentInteractionController extends Controller
{
    /**
     * Daftar jenis konten yang boleh menggunakan interaksi.
     */
    private function resolveContent(string $type, int $id): Model
    {
        $models = [
            'book' => Book::class,
            'literary-work' => LiteraryWork::class,
            'forum-topic' => ForumTopic::class,
            'post' => Post::class,
        ];

        if (! isset($models[$type])) {
            abort(404, 'Konten tidak ditemukan.');
        }

        $content = $models[$type]::query()->findOrFail($id);

        // Buku hanya bisa diinteraksikan jika sudah diterbitkan.
        if (
            $content instanceof Book &&
            $content->status !== 'published'
        ) {
            abort(404, 'Konten tidak ditemukan.');
        }

        // Karya literasi hanya bisa diinteraksikan jika disetujui.
        if (
            $content instanceof LiteraryWork &&
            $content->status !== 'approved'
        ) {
            abort(404, 'Konten tidak ditemukan.');
        }

        // Diskusi forum hanya bisa diinteraksikan jika terbuka atau tertutup.
        if (
            $content instanceof ForumTopic &&
            ! in_array($content->status, ['open', 'closed'], true)
        ) {
            abort(404, 'Konten tidak ditemukan.');
        }

        // Postingan komunitas hanya bisa diinteraksikan jika diterbitkan.
        if (
            $content instanceof Post &&
            $content->status !== 'published'
        ) {
            abort(404, 'Konten tidak ditemukan.');
        }

        return $content;
    }

    /**
     * Respons jumlah interaksi untuk AJAX.
     */
    private function interactionCounts(Model $content): array
    {
        $query = Comment::query()
            ->where('commentable_type', $content->getMorphClass())
            ->where('commentable_id', $content->getKey())
            ->where('status', 'visible');

        $commentsCount = (clone $query)
            ->whereNull('parent_id')
            ->count();

        $totalCount = (clone $query)->count();

        $counts = [
            'likes_count' => $content->likes()->count(),
            'comments_count' => $commentsCount,
            'replies_count' => $totalCount - $commentsCount,
            'total_comments_count' => $totalCount,
        ];

        // Favorit hanya berlaku untuk konten yang memiliki relasi favorites.
        if (! $content instanceof Post) {
            $counts['favorites_count'] = $content->favorites()->count();
        }

        return $counts;
    }

    /**
     * Like dan batal like.
     */
    public function toggleLike(
        Request $request,
        string $type,
        int $id,
        ContentInteractionService $service
    ): JsonResponse {
        $content = $this->resolveContent($type, $id);

        $isLiked = $service->toggleLike($content);

        return response()->json([
            'success' => true,
            'is_liked' => $isLiked,
            'message' => $isLiked
                ? 'Berhasil menyukai konten.'
                : 'Like dibatalkan.',
            ...$this->interactionCounts($content),
        ]);
    }

    /**
     * Simpan dan batal simpan favorit.
     */
    public function toggleFavorite(
        Request $request,
        string $type,
        int $id,
        ContentInteractionService $service
    ): JsonResponse {
        $content = $this->resolveContent($type, $id);

        // Postingan komunitas tidak menyediakan fitur favorit.
        if ($content instanceof Post) {
            abort(404, 'Fitur favorit tidak tersedia untuk postingan komunitas.');
        }

        $isFavorited = $service->toggleFavorite($content);

        return response()->json([
            'success' => true,
            'is_favorited' => $isFavorited,
            'message' => $isFavorited
                ? 'Berhasil menambahkan ke favorit.'
                : 'Berhasil menghapus dari favorit.',
            ...$this->interactionCounts($content),
        ]);
    }

    /**
     * Menambahkan komentar atau balasan.
     */
    public function storeComment(
        Request $request,
        string $type,
        int $id,
        ContentInteractionService $service
    ): JsonResponse {
        $content = $this->resolveContent($type, $id);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $comment = $service->storeComment($content, $validated);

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
            ...$this->interactionCounts($content),
        ], 201);
    }

    /**
     * Menghapus komentar atau balasan milik anggota sendiri.
     */
    public function deleteComment(
        Request $request,
        string $type,
        int $id,
        int $commentId
    ): JsonResponse {
        $content = $this->resolveContent($type, $id);

        $comment = Comment::query()
            ->where('id', $commentId)
            ->where('commentable_type', $content->getMorphClass())
            ->where('commentable_id', $content->getKey())
            ->where('user_id', Auth::id())
            ->where('status', 'visible')
            ->firstOrFail();

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dihapus.',
            ...$this->interactionCounts($content),
        ]);
    }
}
