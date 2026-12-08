<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookLoan extends Model
{
    protected $fillable = [
        'book_id',
        'book_file_id',
        'user_id',
        'accessed_at',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'accessed_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function bookFile(): BelongsTo
    {
        return $this->belongsTo(BookFile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && (
                $this->expires_at === null
                || $this->expires_at->isFuture()
            );
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired'
            || (
                $this->expires_at !== null
                && $this->expires_at->isPast()
            );
    }

}
