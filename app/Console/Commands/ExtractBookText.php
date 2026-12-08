<?php

namespace App\Console\Commands;

use App\Models\BookFile;
use App\Services\BookTextExtractionService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('app:extract-book-text {book_file_id : ID file PDF buku} {--force : Paksa ekstraksi ulang}')]
#[Description('Mengekstrak teks PDF buku untuk kebutuhan layanan AI PANGLIMA')]
class ExtractBookText extends Command
{
    public function handle(BookTextExtractionService $service): int
    {
        $bookFileId = (int) $this->argument('book_file_id');

        $bookFile = BookFile::with('book')->find($bookFileId);

        if (!$bookFile) {
            $this->error("File buku dengan ID {$bookFileId} tidak ditemukan.");

            return self::FAILURE;
        }

        if ($bookFile->file_type !== 'pdf') {
            $this->error('File yang dipilih bukan PDF.');

            return self::FAILURE;
        }

        $this->info('Memulai ekstraksi teks PDF...');
        $this->line('Buku: ' . ($bookFile->book?->title ?? '-'));
        $this->line('File: ' . $bookFile->original_filename);

        try {
            $content = $service->process(
                $bookFile,
                (bool) $this->option('force')
            );

            $this->newLine();
            $this->info('Ekstraksi berhasil!');
            $this->table(
                ['Informasi', 'Hasil'],
                [
                    ['Status', $content->processing_status],
                    ['Jumlah halaman', $content->page_count],
                    ['Jumlah kata', $content->word_count],
                    ['Jumlah potongan teks', $content->chunks()->count()],
                ]
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {
            $this->newLine();
            $this->error('Ekstraksi gagal: ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
