<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ProductSubscription;

class ProductSubscriptionPolicy
{
    public function view(User $user, ProductSubscription $ps): bool
    {
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) return true;

        // strict: hanya pemilik user_id yang boleh
        return !is_null($ps->user_id) && (int) $ps->user_id === (int) $user->id;
    }
}
