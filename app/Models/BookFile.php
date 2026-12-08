<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookFile extends Model
{
    protected $fillable = [
        'book_id',
        'file_path',
        'original_filename',
        'file_type',
        'file_size',
        'page_count',
        'access_type',
        'license_name',
        'license_notes',
        'rights_holder',
        'allow_download',
        'max_concurrent_access',
        'access_start_date',
        'access_end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'page_count' => 'integer',
            'allow_download' => 'boolean',
            'max_concurrent_access' => 'integer',
            'access_start_date' => 'date',
            'access_end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(BookLoan::class)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }


    public function content(): HasOne
    {
        return $this->hasOne(BookContent::class);
    }
    

}
