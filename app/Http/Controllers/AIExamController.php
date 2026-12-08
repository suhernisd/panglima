<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AIExamController extends Controller
{
    public function create(Book $book): View|RedirectResponse
    {
        abort_unless($book->status === 'published', 404);

        $book->load([
            'aiSetting',
            'activePdfFile.content',
            'authors',
        ]);

        // Pastikan fitur AI Penguji diaktifkan oleh admin.
        abort_unless(
            $book->aiSetting?->ai_exam_enabled,
            404
        );

        // Cari PDF aktif yang sudah selesai diekstrak.
        $bookFile = $book->activePdfFile->first(function ($file) {
            return $file->content?->processing_status === 'completed'
                && filled($file->content?->extracted_text);
        });

        if (! $bookFile) {
            return redirect()
                ->route('panglima.digital-library.show', $book->slug)
                ->with('warning', 'Materi buku belum siap digunakan untuk AI Penguji.');
        }

        return view('panglima.ai-exam.create', compact('book'));
    }
}