<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use RuntimeException;
use Throwable;

class PdfTextExtractionService
{
    /**
     * Mengekstrak teks PDF per halaman.
     *
     * @return array
     */
    public function extract(string $filePath): array
    {
        if (! is_file($filePath)) {
            throw new RuntimeException('File PDF tidak ditemukan.');
        }

        try {
            $parser = new Parser();

            $pdf = $parser->parseFile($filePath);

            $pdfPages = $pdf->getPages();

            $pages = [];

            foreach ($pdfPages as $index => $page) {
                $text = $page->getText();

                // Rapikan spasi dan baris kosong.
                $text = preg_replace('/[ \t]+/', ' ', $text);
                $text = preg_replace("/\n{3,}/", "\n\n", $text);
                $text = trim($text);

                $pages[] = [
                    'page_number' => $index + 1,
                    'text' => $text,
                    'word_count' => str_word_count($text),
                    'is_empty' => $text === '',
                ];
            }

            return [
                'page_count' => count($pages),
                'word_count' => array_sum(
                    array_column($pages, 'word_count')
                ),
                'pages' => $pages,
            ];

        } catch (Throwable $e) {
            throw new RuntimeException(
                'Gagal mengekstrak isi PDF: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }
}
