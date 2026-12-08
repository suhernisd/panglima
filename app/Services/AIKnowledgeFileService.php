<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;
use Smalot\PdfParser\Parser;
use ZipArchive;

class AIKnowledgeFileService
{
    /**
     * Ekstrak teks dari PDF, DOCX, atau TXT.
     */
    public function extract(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        $text = match ($extension) {
            'pdf' => $this->extractPdf($file),
            'docx' => $this->extractDocx($file),
            'txt' => $this->extractTxt($file),
            default => throw new RuntimeException(
                'Format dokumen tidak didukung.'
            ),
        };

        $text = $this->normalizeText($text);

        if ($text === '') {
            throw new RuntimeException(
                'Tidak ditemukan teks dalam dokumen. Pastikan dokumen bukan PDF hasil scan tanpa teks.'
            );
        }

        return $text;
    }

    /**
     * Ekstraksi PDF.
     */
    private function extractPdf(UploadedFile $file): string
    {
        $parser = new Parser();

        $pdf = $parser->parseFile($file->getRealPath());

        return $pdf->getText();
    }

    /**
     * Ekstraksi DOCX menggunakan ZipArchive.
     */
    private function extractDocx(UploadedFile $file): string
    {
        $zip = new ZipArchive();

        if ($zip->open($file->getRealPath()) !== true) {
            throw new RuntimeException(
                'Dokumen Word tidak dapat dibuka.'
            );
        }

        try {
            $content = $zip->getFromName('word/document.xml');

            if ($content === false) {
                throw new RuntimeException(
                    'Isi dokumen Word tidak ditemukan.'
                );
            }

            $xml = simplexml_load_string($content);

            if ($xml === false) {
                throw new RuntimeException(
                    'Struktur dokumen Word tidak valid.'
                );
            }

            $xml->registerXPathNamespace(
                'w',
                'http://schemas.openxmlformats.org/wordprocessingml/2006/main'
            );

            $paragraphs = [];

            foreach ($xml->xpath('//w:p') ?: [] as $paragraph) {
                $paragraphText = [];

                foreach ($paragraph->xpath('.//w:t') ?: [] as $node) {
                    $paragraphText[] = (string) $node;
                }

                $paragraphs[] = implode('', $paragraphText);
            }

            return implode("\n\n", $paragraphs);
        } finally {
            $zip->close();
        }
    }

    /**
     * Ekstraksi TXT.
     */
    private function extractTxt(UploadedFile $file): string
    {
        $text = file_get_contents($file->getRealPath());

        if ($text === false) {
            throw new RuntimeException(
                'File TXT tidak dapat dibaca.'
            );
        }

        return mb_convert_encoding($text, 'UTF-8', 'UTF-8, Windows-1252, ISO-8859-1');
    }

    /**
     * Membersihkan teks hasil ekstraksi.
     */
    private function normalizeText(string $text): string
    {
        $text = Str::replace("\0", '', $text);
        $text = preg_replace('/[ \t]+/u', ' ', $text);
        $text = preg_replace("/\n{3,}/u", "\n\n", $text);

        return trim($text);
    }
}
