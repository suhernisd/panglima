<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberActivityBest extends Model
{
    protected $fillable = [
        'user_id',
        'activity_id',
        'activity_version',
        'best_score',
        'max_score',
        'best_attempt_id',
        'achieved_at',
    ];

    protected function casts(): array
    {
        return [
            'activity_version' => 'integer',
            'best_score' => 'integer',
            'max_score' => 'integer',
            'achieved_at' => 'datetime',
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

    public function bestAttempt(): BelongsTo
    {
        return $this->belongsTo(
            ActivityAttempt::class,
            'best_attempt_id'
        );
    }
}
