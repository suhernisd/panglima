<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'submission_type',
        'xp_track',
        'xp_amount',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'xp_amount' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function literaryWorks(): HasMany
    {
        return $this->hasMany(LiteraryWork::class);
    }
}
