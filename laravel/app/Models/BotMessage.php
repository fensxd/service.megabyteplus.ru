<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BotMessage extends Model
{
    protected $fillable = [
        'bot_chat_id',
        'external_message_id',
        'direction',
        'text',
        'payload'
    ];

    public function chat(): BelongsTo
    {
        return $this->belongsTo(BotChat::class, 'bot_chat_id');
    }
}
