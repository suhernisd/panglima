<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionTopic extends Model
{
    protected $fillable = [
        'literacy_domain_id',
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function literacyDomain(): BelongsTo
    {
        return $this->belongsTo(LiteracyDomain::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(QuestionGroup::class);
    }
}
