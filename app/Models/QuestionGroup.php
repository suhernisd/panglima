<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionGroup extends Model
{
    protected $fillable = [
        'question_topic_id',
        'title',
        'description',
        'target_level',
        'difficulty',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(
            QuestionTopic::class,
            'question_topic_id'
        );
    }

    public function questions(): HasMany
    {
        return $this->hasMany(
            ActivityQuestion::class,
            'question_group_id'
        )->orderBy('sort_order');
    }
}
