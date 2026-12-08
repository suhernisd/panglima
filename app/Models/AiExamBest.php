<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiExamBest extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'best_score',
        'max_score',
        'best_session_id',
        'achieved_at',
    ];

    protected function casts(): array
    {
        return [
            'best_score' => 'integer',
            'max_score' => 'integer',
            'achieved_at' => 'datetime',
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

    public function bestSession(): BelongsTo
    {
        return $this->belongsTo(
            AiExamSession::class,
            'best_session_id'
        );
    }
}
