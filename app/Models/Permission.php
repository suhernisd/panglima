<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'route_name',
        'icon',
        'is_coming_soon',
        'module_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_coming_soon' => 'boolean',
        ];
    }


    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withTimestamps();
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
