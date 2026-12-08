<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiExamSession extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'book_file_id',
        'difficulty',
        'question_count',
        'questions',
        'answer_key',
        'status',
        'score',
        'max_score',
        'xp_delta',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'question_count' => 'integer',
            'questions' => 'array',
            'answer_key' => 'array',
            'score' => 'integer',
            'max_score' => 'integer',
            'xp_delta' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function bookFile(): BelongsTo
    {
        return $this->belongsTo(BookFile::class);
    }
}
