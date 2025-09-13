<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class WebhookCall extends Model
{
    protected $fillable = ['provider', 'request_id', 'external_ref', 'signature', 'payload', 'processed_at', 'result'];
    protected $casts = ['processed_at' => 'datetime'];
}
