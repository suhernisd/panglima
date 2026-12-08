<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkRevision extends Model
{
    protected $fillable = [
        'literary_work_id',
        'literacy_domain_id',
        'submitted_by',
        'revision_number',
        'title',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'cover_path',
        'youtube_url',
        'external_url',
        'submission_notes',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function literaryWork(): BelongsTo
    {
        return $this->belongsTo(LiteraryWork::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function literacyDomain(): BelongsTo
    {
        return $this->belongsTo(LiteracyDomain::class);
    }
}
