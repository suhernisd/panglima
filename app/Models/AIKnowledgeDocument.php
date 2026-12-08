<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AIKnowledgeDocument extends Model
{
    protected $table = 'ai_knowledge_documents';
    
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'source_type',
        'original_filename',
        'file_path',
        'file_type',
        'file_size',
        'content',
        'processing_status',
        'publication_status',
        'created_by',
        'updated_by',
        'published_at',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'published_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AIKnowledgeCategory::class, 'category_id');
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(AIKnowledgeChunk::class, 'document_id')
            ->orderBy('chunk_index');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
