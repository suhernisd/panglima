<?php

namespace App\Http\Controllers;

use App\Models\BookLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookReaderController extends Controller
{
    public function show(Request $request, BookLoan $loan): StreamedResponse
    {
        // Pastikan akses milik anggota yang login.
        abort_unless(
            $loan->user_id === $request->user()->id,
            403,
            'Maaf, Anda belum memiliki akses untuk membaca buku ini.'
        );

        $now = now();

        // Periksa status dan masa peminjaman.
        abort_unless(
            $loan->status === 'active' &&
            $loan->expires_at !== null &&
            $loan->expires_at->isAfter($now),
            403,
            'Masa akses buku sudah berakhir. Silakan pinjam kembali untuk melanjutkan membaca.'
        );

        $file = $loan->bookFile;

        // Periksa ketersediaan file.
        abort_unless(
            $file &&
            $file->is_active &&
            $file->file_type === 'pdf' &&
            $file->book_id === $loan->book_id,
            404,
            'Maaf, buku ini belum tersedia untuk dibaca.'
        );

        // Periksa jenis akses.
        abort_unless(
            $file->access_type === 'registered',
            403,
            'Jenis akses buku tidak valid.'
        );

        // Periksa masa berlaku lisensi.
        abort_unless(
            ! $file->access_start_date ||
            $file->access_start_date->startOfDay()->isBefore($now) ||
            $file->access_start_date->isToday(),
            403,
            'Masa akses buku belum dimulai.'
        );

        abort_unless(
            ! $file->access_end_date ||
            $file->access_end_date->endOfDay()->isAfter($now),
            403,
            'Masa lisensi buku sudah berakhir.'
        );

        // Pastikan buku masih diterbitkan.
        abort_unless(
            $loan->book &&
            $loan->book->status === 'published',
            404,
            'Buku tidak tersedia.'
        );

        // Pastikan PDF benar-benar tersedia di penyimpanan privat.
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($file->file_path),
            404,
            'File PDF tidak ditemukan.'
        );

        $path = $disk->path($file->file_path);

        return response()->stream(
            function () use ($path) {
                readfile($path);
            },
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            ]
        );
    }
}
