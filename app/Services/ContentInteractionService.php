<?php

namespace App\Services;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContentInteractionService
{
    /**
     * Memastikan anggota sudah login.
     */
    private function userId(): int
    {
        $userId = Auth::id();

        if (! $userId) {
            abort(401, 'Silakan login untuk melakukan interaksi.');
        }

        return (int) $userId;
    }

    /**
     * Like atau batal like.
     */
    public function toggleLike(Model $content): bool
    {
        $userId = $this->userId();

        return DB::transaction(function () use ($content, $userId) {

            // Mengunci konten untuk mencegah toggle bersamaan.
            $content->newQuery()
                ->whereKey($content->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $like = $content->likes()
                ->where('user_id', $userId)
                ->first();

            if ($like) {
                $like->delete();

                return false;
            }

            $content->likes()->create([
                'user_id' => $userId,
            ]);

            return true;
        });
    }

    /**
     * Simpan atau hapus favorit.
     */
    public function toggleFavorite(Model $content): bool
    {
        $userId = $this->userId();

        return DB::transaction(function () use ($content, $userId) {

            $content->newQuery()
                ->whereKey($content->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $favorite = $content->favorites()
                ->where('user_id', $userId)
                ->first();

            if ($favorite) {
                $favorite->delete();

                return false;
            }

            $content->favorites()->create([
                'user_id' => $userId,
            ]);

            return true;
        });
    }

    /**
     * Simpan komentar atau balasan.
     *
     * Balasan hanya boleh ditujukan kepada komentar utama
     * yang terlihat dan berasal dari konten yang sama.
     */
    public function storeComment(Model $content, array $data): Comment
    {
        $userId = $this->userId();

        return DB::transaction(function () use ($content, $data, $userId) {

            $parentId = null;

            if (! empty($data['parent_id'])) {

                $parent = Comment::query()
                    ->where('id', $data['parent_id'])
                    ->where('commentable_type', $content->getMorphClass())
                    ->where('commentable_id', $content->getKey())
                    ->whereNull('parent_id')
                    ->where('status', 'visible')
                    ->first();

                if (! $parent) {
                    throw ValidationException::withMessages([
                        'parent_id' => 'Komentar yang akan dibalas tidak ditemukan atau tidak dapat dibalas.',
                    ]);
                }

                $parentId = $parent->id;
            }

            $comment = Comment::create([
                'user_id' => $userId,
                'commentable_type' => $content->getMorphClass(),
                'commentable_id' => $content->getKey(),
                'parent_id' => $parentId,
                'body' => trim($data['body']),
                'status' => 'visible',
            ]);

            return $comment->load('user');
        });
    }
}
