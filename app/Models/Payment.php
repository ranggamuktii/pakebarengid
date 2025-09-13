<?php


namespace App\Models;


use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Payment extends Model
{
    use HasFactory;


    protected $fillable = [
        'booking_id',
        'provider',
        'channel',
        'amount',
        'currency',
        'status',
        'external_ref',
        'invoice_number',
        'request_id',
        'signature',
        'expired_at',
        'paid_at',
        'metadata'
    ];


    protected $casts = [
        'metadata' => 'array',
        'expired_at' => 'datetime',
        'paid_at' => 'datetime',
        'status' => PaymentStatus::class,
    ];


    public function productSubscription(): BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductSubscription::class, 'product_subscription_id');
    }
}
