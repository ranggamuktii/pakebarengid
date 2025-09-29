<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'applies_to',
        'product_id',
        'max_uses',
        'per_user_limit',
        'min_subtotal',
        'start_at',
        'end_at',
        'is_active',
        'usage_count', // ← pastikan ada
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'start_at'        => 'datetime',
        'end_at'          => 'datetime',
        'max_uses'        => 'integer',
        'per_user_limit'  => 'integer',
        'min_subtotal'    => 'integer',
        'product_id'      => 'integer',
        'value'           => 'integer',
        'usage_count'     => 'integer',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    // ⬇️ Tambahan ini yang hilang
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Validasi ringkas (tanpa I/O eksternal).
     * return ['ok'=>bool, 'discount'=>int, 'total'=>int, 'message'=>string|null]
     */
    public function validateFor(int $productId, int $subtotal, string $packageType, string $customerEmail): array
    {
        $now = now();

        if (!$this->is_active || ($this->start_at && $now->lt($this->start_at)) || ($this->end_at && $now->gt($this->end_at))) {
            return ['ok' => false, 'message' => 'Kupon tidak aktif atau tidak berlaku saat ini.'];
        }

        if (!empty($this->product_id) && (int)$this->product_id !== (int)$productId) {
            return ['ok' => false, 'message' => 'Kupon tidak berlaku untuk produk ini.'];
        }

        $applies = $this->applies_to ?: 'both';
        if ($applies !== 'both' && strcasecmp($applies, $packageType) !== 0) {
            return ['ok' => false, 'message' => 'Kupon tidak berlaku untuk jenis paket.'];
        }

        if (!empty($this->min_subtotal) && $subtotal < (int)$this->min_subtotal) {
            return ['ok' => false, 'message' => 'Nominal belum memenuhi syarat minimal kupon.'];
        }

        if (!empty($this->max_uses) && $this->usages()->count() >= (int)$this->max_uses) {
            return ['ok' => false, 'message' => 'Kuota kupon sudah habis.'];
        }

        if (!empty($this->per_user_limit) && $customerEmail) {
            $usedByUser = $this->usages()->where('email', $customerEmail)->count();
            if ($usedByUser >= (int)$this->per_user_limit) {
                return ['ok' => false, 'message' => 'Batas pemakaian kupon untuk akun ini sudah tercapai.'];
            }
        }

        // Diskon
        $discount = 0;
        if ($this->type === 'percent') {
            $pct = max(0, min(100, (int)$this->value));
            $discount = (int) floor($subtotal * $pct / 100);
        } else {
            $discount = (int) $this->value; // flat
        }
        $discount = max(0, min($discount, $subtotal));
        $total = $subtotal - $discount;

        return ['ok' => true, 'discount' => $discount, 'total' => $total, 'message' => null];
    }
}
