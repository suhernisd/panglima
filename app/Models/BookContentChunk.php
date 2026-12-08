<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookContentChunk extends Model
{
    protected $fillable = [
        'book_content_id',
        'title',
        'content',
        'start_page',
        'end_page',
        'sort_order',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'start_page' => 'integer',
            'end_page' => 'integer',
            'sort_order' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function bookContent(): BelongsTo
    {
        return $this->belongsTo(BookContent::class);
    }
}
