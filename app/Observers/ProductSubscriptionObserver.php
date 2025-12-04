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
        // Format: PB + YYMMDD + PRODUCT_ID + SEQ (3 digit)
        // Contoh: PB2512024001 = PB + 251202 (2 Des 2025) + 4 (Product ID) + 001 (urutan hari ini)

        // Fallback jika belum ada product_id (seharusnya sudah diisi sebelum creating)
        $productId = null;

        // Coba ambil dari context creating model
        $trace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 15);
        foreach ($trace as $frame) {
            if (isset($frame['object']) && $frame['object'] instanceof ProductSubscription) {
                $productId = $frame['object']->product_id;
                break;
            }
        }

        // Jika masih null, gunakan random fallback
        if (!$productId) {
            return $this->generateTrxRandom();
        }

        $date = now()->format('ymd'); // 251204

        // Retry mechanism: coba generate hingga 10x
        for ($attempt = 1; $attempt <= 10; $attempt++) {
            // Hitung sequence berdasarkan database (lebih reliable daripada cache)
            $count = ProductSubscription::whereDate('created_at', today())
                ->where('product_id', $productId)
                ->where('booking_trx_id', 'like', "PB{$date}{$productId}%")
                ->count();

            $seq = $count + $attempt; // Tambah attempt untuk avoid collision

            // Format: PB + YYMMDD + PRODUCT_ID + SEQ (3 digit)
            $seqStr = str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $id = "PB{$date}{$productId}{$seqStr}";

            // Safety check - jika belum ada, gunakan ID ini
            if (!ProductSubscription::where('booking_trx_id', $id)->exists()) {
                return $id;
            }
        }

        // Jika masih collision setelah 10x retry, gunakan random fallback
        return $this->generateTrxRandom();
    }

    private function generateTrxRandom(): string
    {
        // Fallback: PB + timestamp (12 digit) + random (4 digit)
        for ($i = 0; $i < 5; $i++) {
            $timestamp = now()->format('ymdHis'); // 251202143059
            $rand = str_pad((string)mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $id = "PB{$timestamp}{$rand}";
            if (!ProductSubscription::where('booking_trx_id', $id)->exists()) {
                return $id;
            }
        }
        // Ultimate fallback: PB + microtime
        return 'PB' . str_replace('.', '', (string)microtime(true));
    }

    /**
     * Event lain tidak perlu diisi untuk kasus ini.
     */
    public function created(ProductSubscription $productSubscription): void {}
    public function deleted(ProductSubscription $productSubscription): void {}
    public function restored(ProductSubscription $productSubscription): void {}
    public function forceDeleted(ProductSubscription $productSubscription): void {}
}
