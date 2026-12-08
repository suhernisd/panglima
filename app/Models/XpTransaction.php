<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XpTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'track',
        'amount',
        'source_type',
        'source_id',
        'idempotency_key',
        'activity_attempt_id',
        'awarded_by',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'source_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activityAttempt(): BelongsTo
    {
        return $this->belongsTo(
            ActivityAttempt::class,
            'activity_attempt_id'
        );
    }

    public function awardedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'awarded_by'
        );
    }
}
