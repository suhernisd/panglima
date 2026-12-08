<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\QuestionTopic;

class LiteracyDomain extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function questionTopics(): HasMany
    {
        return $this->hasMany(QuestionTopic::class);
    }

    public function literaryWorks(): HasMany
    {
        return $this->hasMany(LiteraryWork::class);
    }

    public function contributionSubmissions(): HasMany
    {
        return $this->hasMany(ContributionSubmission::class);
    }
}
