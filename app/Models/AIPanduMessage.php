<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIPanduMessage extends Model
{
    protected $table = 'ai_pandu_messages';

    protected $fillable = [
        'conversation_id',
        'role',
        'content',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(
            AIPanduConversation::class,
            'conversation_id'
        );
    }
}
