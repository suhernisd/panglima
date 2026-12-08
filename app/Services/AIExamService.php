<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookContentChunk;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class AIExamService
{
    /**
     * Mengambil materi buku sebagai sumber pembuatan soal.
     */
    public function getBookMaterials(Book $book): Collection
    {
        $book->loadMissing('activePdfFile.content.chunks');

        $bookFile = $book->activePdfFile->first(function ($file) {
            return $file->content?->processing_status === 'completed'
                && $file->content->chunks->isNotEmpty();
        });

        if (! $bookFile) {
            throw ValidationException::withMessages([
                'book' => 'Materi buku belum siap digunakan untuk AI Penguji.',
            ]);
        }

        return $bookFile->content->chunks;
    }

    /**
     * Menyiapkan konteks materi untuk AI.
     */
    public function buildBookContext(Collection $chunks): string
    {
        return $chunks
            ->map(function ($chunk) {
                return sprintf(
                    "[Halaman %s]\n%s",
                    $chunk->start_page ?? '-',
                    $chunk->content
                );
            })
            ->implode("\n\n");
    }

    /**
     * Validasi jumlah soal dan tingkat kesulitan.
     */
    public function validateExamOptions(
        int $questionCount,
        string $difficulty
    ): void {
        if (! in_array($questionCount, [5, 10, 15, 20], true)) {
            throw ValidationException::withMessages([
                'question_count' => 'Jumlah soal harus 5, 10, 15, atau 20.',
            ]);
        }

        if (! in_array($difficulty, ['mudah', 'sedang', 'sulit'], true)) {
            throw ValidationException::withMessages([
                'difficulty' => 'Tingkat kesulitan tidak valid.',
            ]);
        }
    }
}
