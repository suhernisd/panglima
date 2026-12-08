<?php

namespace App\Http\Controllers;

use App\Models\LiteraryWork;
use App\Services\ContentInteractionService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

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

        // Karya yang belum disetujui tidak boleh menerima interaksi.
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
        string $type,
        int $id,
        ContentInteractionService $service
    ) {
        $content = $this->resolveContent($type, $id);

        $isLiked = $service->toggleLike($content);

        return back()->with(
            'success',
            $isLiked
                ? 'Konten berhasil disukai.'
                : 'Like berhasil dibatalkan.'
        );
    }

    /**
     * Simpan dan batal simpan favorit.
     */
    public function toggleFavorite(
        string $type,
        int $id,
        ContentInteractionService $service
    ) {
        $content = $this->resolveContent($type, $id);

        $isFavorited = $service->toggleFavorite($content);

        return back()->with(
            'success',
            $isFavorited
                ? 'Konten berhasil disimpan ke favorit.'
                : 'Konten dihapus dari favorit.'
        );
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

        $service->storeComment($content, $validated);

        return back()->with(
            'success',
            'Komentar berhasil dikirim.'
        );
    }
}