<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MayarWebhookLog extends Model
{
    protected $fillable = [
        'event',
        'transaction_id',
        'status',
        'payload',
        'result',
        'error_message',
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}
