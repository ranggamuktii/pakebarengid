<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_amount',
        'max_uses',
        'max_uses_per_user',
        'starts_at',
        'ends_at',
        'is_active',
        'is_global',
        'is_featured',
        'feature_badge',
        'usage_count',
    ];

    protected $casts = [
        'starts_at'        => 'datetime',
        'ends_at'          => 'datetime',
        'is_active'        => 'boolean',
        'is_global'        => 'boolean',
        'is_featured'      => 'boolean',
        'feature_badge'    => 'string',
        'max_uses'         => 'integer',
        'max_uses_per_user' => 'integer',
        'min_amount'       => 'integer',
        'value'            => 'integer',
        'usage_count'      => 'integer',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withTimestamps();
    }

    public function scopeCurrentlyActive($query)
    {
        return $query
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->where(function ($q) {
                $q->whereNull('max_uses')->orWhereColumn('usage_count', '<', 'max_uses');
            });
    }

    public function isWithinWindow(): bool
    {
        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->hasExpired()) {
            return false;
        }

        return true;
    }

    public function hasExpired(): bool
    {
        return $this->ends_at ? now()->gt($this->ends_at) : false;
    }

    public function appliesToProduct(int $productId): bool
    {
        if ($this->is_global) {
            return true;
        }

        if (!$this->relationLoaded('products')) {
            $this->loadMissing('products:id');
        }

        return $this->products->contains('id', $productId);
    }

    /**
     * Validasi ringkas (tanpa I/O eksternal).
     * return ['ok'=>bool, 'discount'=>int, 'total'=>int, 'message'=>string|null]
     */
    public function validateFor(int $productId, int $subtotal, string $customerEmail): array
    {
        $now = now();

        if (!$this->is_active) {
            return ['ok' => false, 'message' => 'Kupon sudah tidak aktif.'];
        }

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return ['ok' => false, 'message' => 'Kupon belum aktif.'];
        }

        if ($this->hasExpired()) {
            return ['ok' => false, 'message' => 'Kupon sudah kedaluwarsa.'];
        }

        if (!$this->appliesToProduct($productId)) {
            return ['ok' => false, 'message' => 'Kupon tidak berlaku untuk produk ini.'];
        }

        if (!empty($this->min_amount) && $subtotal < (int)$this->min_amount) {
            return ['ok' => false, 'message' => 'Nominal belum memenuhi syarat minimal kupon.'];
        }

        if (!empty($this->max_uses) && (int) ($this->usage_count ?? 0) >= (int) $this->max_uses) {
            return ['ok' => false, 'message' => 'Kuota kupon sudah habis.'];
        }

        if (!empty($this->max_uses_per_user) && $customerEmail) {
            $usedByUser = $this->usages()->where('email', $customerEmail)->count();
            if ($usedByUser >= (int)$this->max_uses_per_user) {
                return ['ok' => false, 'message' => 'Batas pemakaian kupon untuk akun ini sudah tercapai.'];
            }
        }

        // Diskon
        $discount = 0;
        if ($this->type === 'percent') {
            $pct = max(0, min(100, (int) $this->value));
            $discount = (int) floor($subtotal * $pct / 100);
        } else {
            $discount = (int) $this->value;
        }
        $discount = max(0, min($discount, $subtotal));
        $total = $subtotal - $discount;

        return ['ok' => true, 'discount' => $discount, 'total' => $total, 'message' => null];
    }
}
