<?php

namespace App\Models;

use App\Models\Favorite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'book_category_id',
        'title',
        'subtitle',
        'slug',
        'isbn',
        'edition',
        'printing',
        'language',
        'ddc_classification',
        'publisher',
        'publication_city',
        'publication_year',
        'page_count',
        'dimension',
        'synopsis',
        'keywords',
        'cover_path',
        'created_by',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'publication_year' => 'integer',
            'page_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class)
            ->withPivot('role', 'sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function files(): HasMany
    {
        return $this->hasMany(BookFile::class);
    }

    public function activePdfFile(): HasMany
    {
        return $this->hasMany(BookFile::class)
            ->where('is_active', true)
            ->where('file_type', 'pdf')
            ->where('access_type', 'registered');
    }


    public function loans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')
            ->whereNull('parent_id')
            ->where('status', 'visible')
            ->orderBy('created_at');
    }

    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    public function aiSetting(): HasOne
    {
        return $this->hasOne(BookAiSetting::class);
    }
}
