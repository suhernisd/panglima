<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookAiSetting extends Model
{
    protected $fillable = [
        'book_id',
        'ai_exam_enabled',
        'ai_reader_enabled',
    ];

    protected function casts(): array
    {
        return [
            'ai_exam_enabled' => 'boolean',
            'ai_reader_enabled' => 'boolean',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
