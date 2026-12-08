<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityQuestion extends Model
{
    protected $fillable = [
        'activity_id',
        'question_group_id',
        'question',
        'question_type',
        'points',
        'explanation',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Relasi lama, dipertahankan untuk kompatibilitas.
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    // Relasi ke banyak kuis melalui tabel penghubung.
    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(
            Activity::class,
            'activity_question_assignments',
            'activity_question_id',
            'activity_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function questionGroup(): BelongsTo
    {
        return $this->belongsTo(
            QuestionGroup::class,
            'question_group_id'
        );
    }

    public function options(): HasMany
    {
        return $this->hasMany(ActivityQuestionOption::class)
            ->orderBy('sort_order');
    }
}
