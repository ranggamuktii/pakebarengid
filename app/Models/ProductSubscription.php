<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        // Bank/payment info (manual/jalur lama)
        'customer_bank_name',
        'customer_bank_number',
        'customer_bank_account',
        'payment_method',
        'issuer',
        // Kupon/discount (pastikan migrasinya ada)
        'coupon_id',
        'coupon_code',
        'discount_amount',
        // Status & identitas booking
        'is_paid',
        'is_sent_to_customer',
        'sent_status',
        'sent_at',
        'paid_at',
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
        'qris_url',
        'qris_actions',
        'qris_expires_at',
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

        // kupon
        'coupon_id'                  => 'integer',
        'discount_amount'            => 'integer',

        'is_paid'                    => 'boolean',
        'is_sent_to_customer'        => 'boolean',
        'paid_at'                    => 'datetime',
        'sent_at'                    => 'datetime',
        'gateway_gross_amount'       => 'integer',
        'gateway_raw'                => 'array',
        'qris_actions'               => 'array',
        'qris_expires_at'            => 'datetime',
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

    public function package(): BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductPackage::class, 'product_package_id');
    }

    public function packageDetail(): BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductPackageDetail::class, 'product_package_detail_id');
    }
}
