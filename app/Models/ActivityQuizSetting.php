<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityQuizSetting extends Model
{
    protected $fillable = [
        'activity_id',
        'question_limit',
        'question_selection_method',
        'scoring_enabled',
        'max_score',
        'time_limit_seconds',
        'max_attempts',
        'shuffle_questions',
        'shuffle_options',
    ];

    protected function casts(): array
    {
        return [
            'question_limit' => 'integer',
            'question_selection_method' => 'string',
            'scoring_enabled' => 'boolean',
            'max_score' => 'integer',
            'time_limit_seconds' => 'integer',
            'max_attempts' => 'integer',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
