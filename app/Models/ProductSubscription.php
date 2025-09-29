<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductSubscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_package_id',
        'product_package_detail_id',
        'name',
        'email',
        'phone',
        'duration',
        'price',
        'total_amount',
        'customer_bank_name',
        'customer_bank_number',
        'customer_bank_account',
        'payment_method',
        'is_paid',
        'booking_trx_id',
        // Midtrans / payment gateway
        'payment_gateway',
        'gateway_order_id',
        'gateway_transaction_id',
        'gateway_payment_type',
        'gateway_status',
        'gateway_gross_amount',
        'snap_token',
        'snap_redirect_url',
        'paid_at',
        'gateway_raw',
    ];

    protected $casts = [
        // relasi/id & angka
        'user_id'                    => 'integer',
        'product_id'                 => 'integer',
        'product_package_id'         => 'integer',
        'product_package_detail_id'  => 'integer',
        'duration'                   => 'integer',
        'price'                      => 'integer',
        'total_amount'               => 'integer',
        'gateway_gross_amount'       => 'integer',

        // status & waktu
        'is_paid'   => 'boolean',
        'paid_at'   => 'datetime',
        // SoftDeletes akan otomatis cast deleted_at ke datetime

        // payload Midtrans (kolom tipe JSON)
        'gateway_raw' => 'array',
    ];

    protected $hidden = [
        'gateway_raw',
        'snap_token',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function group(): HasOne
    {
        return $this->hasOne(SubscriptionGroup::class, 'product_subscription_id');
    }
}
