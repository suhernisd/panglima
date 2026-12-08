<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Activity extends Model
{
    protected $fillable = [
        'literacy_domain_id',
        'title',
        'slug',
        'description',
        'instructions',
        'type',
        'target_level',
        'xp_track',
        'scoring_enabled',
        'max_score',
        'time_limit_seconds',
        'max_attempts',
        'version',
        'content',
        'status',
        'cover',
    ];

    protected function casts(): array
    {
        return [
            'scoring_enabled' => 'boolean',
            'max_score' => 'integer',
            'time_limit_seconds' => 'integer',
            'max_attempts' => 'integer',
            'version' => 'integer',
            'content' => 'array',
        ];
    }

    public function literacyDomain(): BelongsTo
    {
        return $this->belongsTo(LiteracyDomain::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ActivityAttempt::class);
    }

    public function bestScores(): HasMany
    {
        return $this->hasMany(MemberActivityBest::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ActivityQuestion::class)
            ->orderBy('sort_order');
    }

    public function bankQuestions(): BelongsToMany
    {
        return $this->belongsToMany(
            ActivityQuestion::class,
            'activity_question_assignments',
            'activity_id',
            'activity_question_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function quizSetting(): HasOne
    {
        return $this->hasOne(ActivityQuizSetting::class);
    }

    public function gameSetting(): HasOne
    {
        return $this->hasOne(ActivityGameSetting::class);
    }

}