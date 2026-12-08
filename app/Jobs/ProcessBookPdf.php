<?php

namespace App\Jobs;

use App\Models\BookFile;
use App\Models\BookContent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;
use App\Services\PdfTextExtractionService;

class ProcessBookPdf implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 900;

    public array $backoff = [60, 300, 600];

    public function __construct(
        public int $bookFileId
    ) {
    }

    /**
     * Proses ekstraksi PDF di latar belakang.
     */
    public function handle(
        PdfTextExtractionService $extractor
    ): void {

        $bookFile = BookFile::findOrFail($this->bookFileId);

        // Pastikan file masih aktif dan merupakan PDF.
        if (! $bookFile->is_active || $bookFile->file_type !== 'pdf') {
            throw new RuntimeException(
                'File PDF sudah tidak aktif atau bukan PDF.'
            );
        }

        $disk = Storage::disk('local');

        if (! $disk->exists($bookFile->file_path)) {
            throw new RuntimeException('File PDF tidak ditemukan.');
        }

        $filePath = $disk->path($bookFile->file_path);

        // Siapkan catatan pemrosesan.
        $content = BookContent::firstOrNew([
            'book_file_id' => $bookFile->id,
        ]);

        $content->processing_status = 'processing';
        $content->error_message = null;
        $content->processed_at = null;
        $content->save();

        // Identifikasi file agar perubahan file dapat dideteksi.
        $fileHash = hash_file('sha256', $filePath);

        if ($fileHash === false) {
            throw new RuntimeException('Gagal membaca identitas file PDF.');
        }

        // Ekstraksi teks per halaman.
        $result = $extractor->extract($filePath);

        $extractedPages = [];
        $chunks = [];

        foreach ($result['pages'] as $page) {

            $text = trim($page['text']);

            if ($text === '') {
                continue;
            }

            $pageNumber = $page['page_number'];

            $extractedPages[] =
                "=== HALAMAN {$pageNumber} ===\n" . $text;

            $chunks[] = [
                'title' => "Halaman {$pageNumber}",
                'content' => $text,
                'start_page' => $pageNumber,
                'end_page' => $pageNumber,
            ];
        }

        $fullText = implode("\n\n", $extractedPages);

        // Simpan hasil ekstraksi dan chunk dalam transaksi.
        DB::transaction(function () use (
            $content,
            $result,
            $fileHash,
            $fullText,
            $chunks
        ) {

            $content->update([
                'extracted_text' => $fullText,
                'processing_status' => 'completed',
                'page_count' => $result['page_count'],
                'word_count' => $result['word_count'],
                'file_hash' => $fileHash,
                'error_message' => null,
                'processed_at' => now(),
            ]);

            // Hapus chunk lama jika buku diproses ulang.
            $content->chunks()->delete();

            $rows = [];

            foreach ($chunks as $index => $chunk) {
                $rows[] = [
                    'book_content_id' => $content->id,
                    'title' => $chunk['title'],
                    'content' => $chunk['content'],
                    'start_page' => $chunk['start_page'],
                    'end_page' => $chunk['end_page'],
                    'sort_order' => $index + 1,
                    'metadata' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Insert bertahap agar tidak terlalu berat.
            foreach (array_chunk($rows, 100) as $batch) {
                DB::table('book_content_chunks')->insert($batch);
            }
        });
    }

    /**
     * Catat kegagalan setelah seluruh percobaan habis.
     */
    public function failed(Throwable $exception): void
    {
        $content = BookContent::firstOrNew([
            'book_file_id' => $this->bookFileId,
        ]);

        $content->processing_status = 'failed';
        $content->error_message = mb_substr(
            $exception->getMessage(),
            0,
            5000
        );
        $content->save();
    }
}
