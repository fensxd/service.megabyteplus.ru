<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BotMessage extends Model
{
    public function chat(): BelongsTo
    {
        return $this->belongsTo(BotChat::class, 'bot_chat_id');
    }
}
