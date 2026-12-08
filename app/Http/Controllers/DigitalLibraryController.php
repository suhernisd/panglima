<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Support\Facades\Auth;;

class DigitalLibraryController extends Controller
{
    public function index()
    {
        $categories = BookCategory::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->withCount([
                'publishedBooks as books_count'
            ])
            ->orderBy('sort_order')
            ->get();

        $latestBooks = Book::query()
            ->where('status', 'published')
            ->with(['category', 'authors'])
            ->with('activePdfFile')
            ->latest('published_at')
            ->take(8)
            ->get();

        return view('panglima.digital-library.landing', [
            'categories' => $categories,
            'latestBooks' => $latestBooks,
        ]);
    }

    public function show(Book $book)
    {
        // Hanya buku yang sudah diterbitkan yang bisa dilihat.
        abort_unless($book->status === 'published', 404);

        $book->load([
            'category',
            'authors',
            //'activePdfFile',
            'aiSetting',
            'activePdfFile.content',
            'comments.user',
            'comments.replies.user',
        ]);

        $book->loadCount([
            'likes',
            'favorites',
        ]);


        // Periksa kesiapan AI Penguji.
        $aiExamReady = (bool) (
            $book->aiSetting?->ai_exam_enabled
            && $book->activePdfFile->contains(function ($file) {
                return $file->content?->processing_status === 'completed'
                    && filled($file->content?->extracted_text);
            })
        );

        // Periksa apakah anggota sudah menyukai atau menyimpan buku.
        $userId = Auth::id();

        $isLiked = $userId
            ? $book->likes()
                ->where('user_id', $userId)
                ->exists()
            : false;

        $isFavorited = $userId
            ? $book->favorites()
                ->where('user_id', $userId)
                ->exists()
            : false;

        // Ambil buku lain dari kategori yang sama.
        $relatedBooks = Book::query()
            ->where('status', 'published')
            ->where('id', '!=', $book->id)
            ->when(
                $book->book_category_id,
                fn ($query) => $query->where(
                    'book_category_id',
                    $book->book_category_id
                )
            )
            ->with(['category', 'authors'])
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('panglima.digital-library.show', compact(
            'book',
            'relatedBooks',
            'isLiked',
            'isFavorited',
            'aiExamReady'
        ));
    }

}
