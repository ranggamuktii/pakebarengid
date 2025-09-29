<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        static::created(function ($usage) {
            \App\Models\Coupon::whereKey($usage->coupon_id)->increment('usage_count');
        });

        static::deleted(function ($usage) {
            \App\Models\Coupon::whereKey($usage->coupon_id)
                ->where('usage_count', '>', 0)
                ->decrement('usage_count');
        });
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
