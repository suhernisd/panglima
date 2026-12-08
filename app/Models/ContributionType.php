<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContributionType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'xp_track',
        'xp_amount',
        'xp_amount_with_journal',
        'requires_evidence',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'xp_amount' => 'integer',
            'xp_amount_with_journal' => 'integer',
            'requires_evidence' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(
            ContributionSubmission::class,
            'contribution_type_id'
        );
    }
}
