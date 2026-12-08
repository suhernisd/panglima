<?php

namespace App\Services\AI;

use App\Models\AIKnowledgeChunk;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AIPanduKnowledgeService
{
    /**
     * Mencari potongan pengetahuan yang relevan.
     * Hanya mengambil materi yang sudah diterbitkan.
     */
    public function search(string $question, int $limit = 5): Collection
    {
        $keywords = $this->extractKeywords($question);

        if (empty($keywords)) {
            return collect();
        }

        $chunks = AIKnowledgeChunk::query()
            ->with(['document.category'])
            ->whereHas('document', function ($query) {
                $query->where('publication_status', 'published')
                    ->where('processing_status', 'processed');
            })
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $term = '%' . $keyword . '%';

                    $query->orWhere('content', 'like', $term)
                        ->orWhereHas('document', function ($documentQuery) use ($term) {
                            $documentQuery->where('title', 'like', $term)
                                ->orWhere('description', 'like', $term)
                                ->orWhereHas('category', function ($categoryQuery) use ($term) {
                                    $categoryQuery->where('name', 'like', $term);
                                });
                        });
                }
            })
            ->limit(40)
            ->get();

        return $chunks
            ->map(function ($chunk) use ($keywords) {
                $document = $chunk->document;

                $content = Str::lower($chunk->content);
                $title = Str::lower($document->title ?? '');
                $description = Str::lower($document->description ?? '');
                $category = Str::lower($document->category->name ?? '');

                $score = 0;

                foreach ($keywords as $keyword) {
                    $score += substr_count($content, $keyword) * 2;
                    $score += substr_count($title, $keyword) * 5;
                    $score += substr_count($description, $keyword);
                    $score += substr_count($category, $keyword) * 2;
                }

                return [
                    'title' => $document->title,
                    'category' => $document->category->name ?? 'Umum',
                    'content' => $chunk->content,
                    'score' => $score,
                ];
            })
            ->filter(fn ($item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    /**
     * Mengambil kata kunci penting dari pertanyaan.
     */
    private function extractKeywords(string $question): array
    {
        $stopWords = [
            'yang', 'dan', 'atau', 'di', 'ke', 'dari',
            'untuk', 'dengan', 'pada', 'adalah', 'apa',
            'bagaimana', 'mengapa', 'kapan', 'siapa',
            'apakah', 'saya', 'aku', 'anda', 'kamu',
            'ini', 'itu', 'dalam', 'bisa', 'tolong',
            'jelaskan', 'tentang', 'mengenai', 'cara',
            'nya', 'serta', 'juga', 'akan', 'dapat',
        ];

        $text = Str::lower($question);

        $words = preg_split('/[^\p{L}\p{N}]+/u', $text);

        return collect($words)
            ->filter(fn ($word) => mb_strlen($word) >= 2)
            ->reject(fn ($word) => in_array($word, $stopWords, true))
            ->unique()
            ->take(8)
            ->values()
            ->all();
    }
}
