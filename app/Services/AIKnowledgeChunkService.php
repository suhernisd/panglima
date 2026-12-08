<?php

namespace App\Services;

use App\Models\AIKnowledgeDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AIKnowledgeChunkService
{
    /**
     * Memecah isi dokumen menjadi potongan pengetahuan.
     */
    public function rebuild(AIKnowledgeDocument $document): int
    {
        $content = trim($document->content ?? '');

        if ($content === '') {
            throw new \InvalidArgumentException(
                'Isi dokumen tidak boleh kosong.'
            );
        }

        // Normalisasi baris baru.
        $content = preg_replace("/\r\n?/", "\n", $content);

        // Pisahkan berdasarkan paragraf.
        $paragraphs = preg_split(
            '/\n\s*\n/u',
            $content,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $chunks = [];
        $currentChunk = '';
        $maxLength = 1200;

        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);

            if ($paragraph === '') {
                continue;
            }

            // Jika paragraf terlalu panjang, pecah berdasarkan kata.
            if (Str::length($paragraph) > $maxLength) {
                if ($currentChunk !== '') {
                    $chunks[] = $currentChunk;
                    $currentChunk = '';
                }

                $words = preg_split('/\s+/u', $paragraph);
                $part = '';

                foreach ($words as $word) {
                    $candidate = $part === ''
                        ? $word
                        : $part . ' ' . $word;

                    if (Str::length($candidate) > $maxLength && $part !== '') {
                        $chunks[] = $part;
                        $part = $word;
                    } else {
                        $part = $candidate;
                    }
                }

                if ($part !== '') {
                    $currentChunk = $part;
                }

                continue;
            }

            $candidate = $currentChunk === ''
                ? $paragraph
                : $currentChunk . "\n\n" . $paragraph;

            if (Str::length($candidate) > $maxLength) {
                if ($currentChunk !== '') {
                    $chunks[] = $currentChunk;
                }

                $currentChunk = $paragraph;
            } else {
                $currentChunk = $candidate;
            }
        }

        if ($currentChunk !== '') {
            $chunks[] = $currentChunk;
        }

        // Simpan ulang seluruh potongan secara atomik.
        DB::transaction(function () use ($document, $chunks) {
            $document->chunks()->delete();

            foreach ($chunks as $index => $chunk) {
                $document->chunks()->create([
                    'chunk_index' => $index,
                    'content' => $chunk,
                    'content_hash' => hash('sha256', $chunk),
                ]);
            }

            $document->update([
                'processing_status' => 'processed',
                'processed_at' => now(),
            ]);
        });

        return count($chunks);
    }
}
