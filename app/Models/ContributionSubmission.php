<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContributionSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'contribution_type_id',
        'literacy_domain_id',
        'title',
        'description',
        'evidence',
        'status',
        'xp_awarded',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'evidence' => 'array',
            'xp_awarded' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contributionType(): BelongsTo
    {
        return $this->belongsTo(ContributionType::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ContributionRevision::class);
    }

    public function literacyDomain(): BelongsTo
    {
        return $this->belongsTo(LiteracyDomain::class);
    }
}
