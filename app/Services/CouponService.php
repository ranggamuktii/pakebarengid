<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CouponService
{
    public function validateAndCompute(string $code, int $productId, int $subtotal, string $packageType): object
    {
        $coupon = Coupon::whereRaw('LOWER(code) = ?', [strtolower($code)])->first();

        if (!$coupon) {
            throw new RuntimeException('Kupon tidak ditemukan.');
        }
        if ($coupon->starts_at && now()->lt(Carbon::parse($coupon->starts_at))) {
            throw new RuntimeException('Kupon belum aktif.');
        }
        if ($coupon->ends_at && now()->gt(Carbon::parse($coupon->ends_at))) {
            throw new RuntimeException('Kupon sudah kadaluarsa.');
        }
        if ($coupon->max_uses !== null && $coupon->used >= $coupon->max_uses) {
            throw new RuntimeException('Kupon sudah mencapai batas pemakaian.');
        }
        if ($coupon->applies_to && $coupon->applies_to !== 'any') {
            // applies_to: 'sharing' | 'private' | 'any'
            if ($coupon->applies_to !== $packageType) {
                throw new RuntimeException('Kupon tidak berlaku untuk paket ini.');
            }
        }
        if ($coupon->product_id && (int)$coupon->product_id !== $productId) {
            throw new RuntimeException('Kupon tidak berlaku untuk produk ini.');
        }

        // Hitung diskon
        $discount = 0;
        if ($coupon->type === 'percent') {
            $discount = (int) floor($subtotal * ($coupon->value / 100));
            if ($coupon->max_discount) {
                $discount = min($discount, (int)$coupon->max_discount);
            }
        } else { // 'fixed'
            $discount = (int) $coupon->value;
        }
        $discount = max(0, min($discount, $subtotal));

        return (object)[
            'coupon'         => $coupon,
            'discountAmount' => $discount,
            'totalAfter'     => $subtotal - $discount,
        ];
    }

    public function recordUsage(int $couponId, int $subscriptionId, int $amountUsed): void
    {
        CouponUsage::create([
            'coupon_id'             => $couponId,
            'product_subscription_id' => $subscriptionId,
            'amount'                => $amountUsed,
        ]);

        // counter
        DB::table('coupons')->where('id', $couponId)->increment('used');
    }
}
