<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppOutbox extends Model
{
    protected $table = 'whatsapp_outbox';

    protected $fillable = [
        'phone',
        'message',
        'type',
        'payload',
        'status',
        'attempts',
        'error_message',
        'external_id',
        'sent_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'attempts' => 'integer',
        'sent_at' => 'datetime',
    ];
}
