<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberGameProgress extends Model
{
    protected $table = 'member_game_progress';

    protected $fillable = [
        'user_id',
        'activity_id',
        'loss_count',
        'is_locked',
        'locked_at',
        'unlocked_at',
        'reading_completed_at',
        'quiz_score',
        'quiz_passed_at',
    ];

    protected function casts(): array
    {
        return [
            'loss_count' => 'integer',
            'is_locked' => 'boolean',
            'quiz_score' => 'integer',
            'locked_at' => 'datetime',
            'unlocked_at' => 'datetime',
            'reading_completed_at' => 'datetime',
            'quiz_passed_at' => 'datetime',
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
}
