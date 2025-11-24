<?php

namespace App\Observers;

use App\Models\Coupon;

class CouponObserver
{
    /**
     * Handle the Coupon "retrieved" event.
     * Auto-deactivate if expired when loaded from database.
     */
    public function retrieved(Coupon $coupon): void
    {
        if ($coupon->is_active && $coupon->hasExpired()) {
            $coupon->is_active = false;
            $coupon->saveQuietly(); // Save without triggering events
        }
    }
}
