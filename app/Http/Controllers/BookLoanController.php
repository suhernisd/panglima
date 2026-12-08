<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\BookLoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookLoanController extends Controller
{
    public function store(
        Request $request,
        Book $book,
        BookLoanService $bookLoanService
    ): RedirectResponse {
        $loan = $bookLoanService->borrow(
            $request->user(),
            $book
        );

        return redirect()->route('panglima.books.read', $loan);
    }
}
