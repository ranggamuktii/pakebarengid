<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use RuntimeException;

class CouponService
{
    public function validateAndCompute(string $code, int $productId, int $subtotal): object
    {
        $coupon = Coupon::whereRaw('LOWER(code) = ?', [strtolower($code)])->first();

        if (!$coupon) {
            throw new RuntimeException('Kupon tidak ditemukan.');
        }
        if (!$coupon->is_active) {
            throw new RuntimeException('Kupon sudah tidak aktif.');
        }
        if (!$coupon->isWithinWindow()) {
            throw new RuntimeException($coupon->hasExpired() ? 'Kupon telah kedaluwarsa.' : 'Kupon belum aktif.');
        }
        if (!is_null($coupon->max_uses) && $coupon->usage_count >= $coupon->max_uses) {
            throw new RuntimeException('Kupon sudah mencapai batas pemakaian.');
        }
        if (!$coupon->appliesToProduct($productId)) {
            throw new RuntimeException('Kupon tidak berlaku untuk produk ini.');
        }
        if ($coupon->min_amount && $subtotal < (int) $coupon->min_amount) {
            throw new RuntimeException('Subtotal belum memenuhi syarat kupon.');
        }

        // Hitung diskon
        $discount = 0;
        if ($coupon->type === 'percent') {
            $pct = max(0, min(100, (int) $coupon->value));
            $discount = (int) floor($subtotal * ($pct / 100));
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
            'coupon_id'               => $couponId,
            'product_subscription_id' => $subscriptionId,
            'amount'                  => $amountUsed,
        ]);
    }
}
