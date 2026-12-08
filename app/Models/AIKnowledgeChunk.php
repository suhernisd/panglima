<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIKnowledgeChunk extends Model
{
    protected $table = 'ai_knowledge_chunks';
    protected $fillable = [
        'document_id',
        'chunk_index',
        'content',
        'page_number',
        'section_title',
        'metadata',
        'content_hash',
    ];

    protected function casts(): array
    {
        return [
            'chunk_index' => 'integer',
            'page_number' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(AIKnowledgeDocument::class, 'document_id');
    }
}
