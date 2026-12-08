<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookFile;
use App\Models\BookLoan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookLoanService
{
    public function borrow(User $user, Book $book): BookLoan
    {
        return DB::transaction(function () use ($user, $book) {

            // Kunci baris file agar pemeriksaan kuota berjalan bergantian.
            $file = BookFile::query()
                ->where('book_id', $book->id)
                ->where('is_active', true)
                ->where('file_type', 'pdf')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $file) {
                throw ValidationException::withMessages([
                    'book' => 'File buku digital belum tersedia.',
                ]);
            }

            if ($file->access_type !== 'registered') {
                throw ValidationException::withMessages([
                    'book' => 'Jenis akses buku tidak valid.',
                ]);
            }

            // Muat ulang status buku dari database.
            $book = Book::query()->findOrFail($book->id);

            if ($book->status !== 'published') {
                throw ValidationException::withMessages([
                    'book' => 'Buku belum tersedia untuk diakses.',
                ]);
            }

            $now = now();

            if (
                $file->access_start_date &&
                $file->access_start_date->isAfter($now)
            ) {
                throw ValidationException::withMessages([
                    'book' => 'Masa akses buku belum dimulai.',
                ]);
            }

            if (
                $file->access_end_date &&
                $file->access_end_date->endOfDay()->isBefore($now)
            ) {
                throw ValidationException::withMessages([
                    'book' => 'Masa akses buku sudah berakhir.',
                ]);
            }

            // Cek akses aktif milik anggota yang sama.
            $existingLoan = BookLoan::query()
                ->where('book_file_id', $file->id)
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->where('expires_at', '>', $now)
                ->latest('id')
                ->first();

            if ($existingLoan) {
                return $existingLoan;
            }

            // Hitung pembaca aktif.
            $activeLoans = BookLoan::query()
                ->where('book_file_id', $file->id)
                ->where('status', 'active')
                ->where('expires_at', '>', $now)
                ->count();

            if (
                $file->max_concurrent_access !== null &&
                $activeLoans >= $file->max_concurrent_access
            ) {
                throw ValidationException::withMessages([
                    'book' => 'Kuota pembaca buku ini sedang penuh.',
                ]);
            }

            return BookLoan::create([
                'book_id' => $book->id,
                'book_file_id' => $file->id,
                'user_id' => $user->id,
                'accessed_at' => $now,
                'expires_at' => $now->copy()->addDays(7),
                'status' => 'active',
            ]);
        });
    }
}
