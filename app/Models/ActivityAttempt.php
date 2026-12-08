<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ActivityAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'activity_id',
        'activity_version',
        'score',
        'max_score',
        'xp_delta',
        'status',
        'details',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'activity_version' => 'integer',
            'score' => 'integer',
            'max_score' => 'integer',
            'xp_delta' => 'integer',
            'details' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function bestRecord(): HasOne
    {
        return $this->hasOne(
            MemberActivityBest::class,
            'best_attempt_id'
        );
    }

    public function xpTransaction(): HasOne
    {
        return $this->hasOne(
            XpTransaction::class,
            'activity_attempt_id'
        );
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }
}
