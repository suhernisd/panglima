<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'biography',
        'birth_year',
        'nationality',
        'photo_path',
    ];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class)
            ->withPivot('role', 'sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function authoredBooks(): BelongsToMany
    {
        return $this->books()->wherePivot('role', 'author');
    }

    public function editedBooks(): BelongsToMany
    {
        return $this->books()->wherePivot('role', 'editor');
    }
}
