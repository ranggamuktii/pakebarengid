<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CouponUsage extends Model
{
    protected $fillable = [
        'coupon_id',
        'product_subscription_id',
        'email',
        'phone',
        'discount_amount',
        'used_at',
    ];

    protected static function booted()
    {
        static::created(function (self $usage) {
            // Aman walau usage_count masih NULL
            \App\Models\Coupon::whereKey($usage->coupon_id)
                ->update(['usage_count' => DB::raw('COALESCE(usage_count, 0) + 1')]);
        });

        static::deleted(function (self $usage) {
            \App\Models\Coupon::whereKey($usage->coupon_id)
                ->update(['usage_count' => DB::raw('GREATEST(COALESCE(usage_count, 0) - 1, 0)')]);
        });
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function subscription()
    {
        return $this->belongsTo(\App\Models\ProductSubscription::class, 'product_subscription_id');
    }
}
