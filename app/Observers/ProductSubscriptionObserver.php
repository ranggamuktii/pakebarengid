<?php

namespace App\Observers;

use App\Models\ProductSubscription;
use App\Services\BookingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

use App\Models\ProductPackageDetail;

class ProductSubscriptionObserver
{
    /**
     * Pastikan setiap subscription punya booking_trx_id unik.
     */
    public function creating(ProductSubscription $subscription): void
    {
        $subscription->booking_trx_id = $subscription->booking_trx_id ?? $this->generateUniqueTrxId();
    }

    /**
     * Ketika status is_paid berubah dari false -> true,
     * delegasikan seluruh proses finalisasi ke BookingService::finalizePaidSubscription()
     * agar tidak ada query beralias "sg" yang bentrok dengan SoftDeletes.
     */
    public function updated(ProductSubscription $sub)
    {
        // Nonaktifkan grouping di observer agar tidak duplikat.
        // Grouping/finalisasi hanya dilakukan terpusat melalui
        // BookingService::finalizePaidSubscription() (dipanggil dari Midtrans webhook/finish).
        if (!($sub->isDirty('is_paid') && $sub->is_paid)) {
            return;
        }

        // Intentionally left blank.
        // (Biarkan BookingService yang menangani penempatan grup).
    }


    private function generateUniqueTrxId(): string
    {
        $date = now()->format('Ymd');                   // 20251004
        $key  = "order_seq:{$date}";

        // Atomic increment per hari. (Jika store tidak mendukung, sesuaikan.)
        $seq = Cache::increment($key);
        if ($seq === 1) {
            // reset otomatis; cukup lebih lama dari 1 hari
            Cache::put($key, $seq, now()->addDays(2));
        }

        $seqStr = str_pad((string) $seq, 5, '0', STR_PAD_LEFT);  // 00001
        $id = "PB-{$date}-{$seqStr}";

        // Safety check
        if (ProductSubscription::where('booking_trx_id', $id)->exists()) {
            return $this->generateTrxRandom();
        }

        return $id;
    }

    private function generateTrxRandom(): string
    {
        $date = now()->format('Ymd');
        for ($i = 0; $i < 5; $i++) {
            $rand = strtoupper(Str::random(6));
            $id   = "PB-{$date}-{$rand}";
            if (!ProductSubscription::where('booking_trx_id', $id)->exists()) {
                return $id;
            }
        }
        return "PB-{$date}-" . strtoupper(Str::ulid());
    }

    /**
     * Event lain tidak perlu diisi untuk kasus ini.
     */
    public function created(ProductSubscription $productSubscription): void {}
    public function deleted(ProductSubscription $productSubscription): void {}
    public function restored(ProductSubscription $productSubscription): void {}
    public function forceDeleted(ProductSubscription $productSubscription): void {}
}
