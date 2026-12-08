<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Forum extends Model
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

    public function topics(): HasMany
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function activeTopics(): HasMany
    {
        return $this->topics()
            ->where('status', 'open')
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at');
    }

    public function visibleTopics(): HasMany
    {
        return $this->topics()
            ->whereIn('status', ['open', 'closed'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at');
    }


   
}
