<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookContent extends Model
{
    protected $fillable = [
        'book_file_id',
        'extracted_text',
        'processing_status',
        'page_count',
        'word_count',
        'error_message',
        'processed_at',
        'file_hash',
    ];

    protected function casts(): array
    {
        return [
            'page_count' => 'integer',
            'word_count' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public function bookFile(): BelongsTo
    {
        return $this->belongsTo(BookFile::class);
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(BookContentChunk::class)
            ->orderBy('sort_order');
    }
}
