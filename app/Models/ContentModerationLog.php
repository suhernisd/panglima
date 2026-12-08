<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ContentModerationLog extends Model
{
    protected $fillable = [
        'moderator_id',
        'moderatable_type',
        'moderatable_id',
        'action',
        'reason',
        'content_report_id',
    ];

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    public function moderatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(
            ContentReport::class,
            'content_report_id'
        );
    }
}
