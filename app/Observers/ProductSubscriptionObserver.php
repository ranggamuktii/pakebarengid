<?php

namespace App\Observers;

use App\Models\ProductSubscription;
use App\Services\BookingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        // Format: PB + YYMMDD + PRODUCT_ID + SEQ (4 digit)
        // Contoh: PB25120240001 = PB + 251202 (2 Dec 2025) + 4 (Product ID) + 0001

        // Fallback jika belum ada product_id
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

        $date = now()->format('ymd'); // 251211
        $cacheKey = "booking_seq_{$date}_{$productId}";

        // Use Laravel Cache with atomic lock for better performance
        $lock = Cache::lock($cacheKey . '_lock', 10);

        try {
            // Try to acquire lock (10 second timeout)
            if (!$lock->block(10)) {
                Log::warning("Failed to acquire booking ID lock", ['key' => $cacheKey]);
                return $this->generateTrxRandom();
            }

            // Get current max sequence from database
            $pattern = "PB{$date}{$productId}%";
            $maxSeq = DB::table('product_subscriptions')
                ->where('booking_trx_id', 'like', $pattern)
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(SUBSTRING(booking_trx_id, -4) AS UNSIGNED)) as max_seq')
                ->value('max_seq');

            $seq = ($maxSeq ?? 0) + 1;

            // Format with 4 digits for better capacity (up to 9999 per day per product)
            $seqStr = str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $id = "PB{$date}{$productId}{$seqStr}";

            // Final existence check
            if (DB::table('product_subscriptions')->where('booking_trx_id', $id)->exists()) {
                // Edge case: increment and retry once
                $seq++;
                $seqStr = str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
                $id = "PB{$date}{$productId}{$seqStr}";
            }

            return $id;
        } catch (\Exception $e) {
            Log::error("Error generating booking_trx_id", [
                'error' => $e->getMessage(),
                'product_id' => $productId
            ]);
            return $this->generateTrxRandom();
        } finally {
            optional($lock)->release();
        }
    }

    private function generateTrxRandom(): string
    {
        // Fallback: PB + timestamp + random
        for ($i = 0; $i < 10; $i++) {
            $timestamp = now()->format('ymdHis'); // 251211153045
            $rand = strtoupper(Str::random(4)); // A-Z0-9
            $id = "PB{$timestamp}{$rand}";
            if (!DB::table('product_subscriptions')->where('booking_trx_id', $id)->exists()) {
                return $id;
            }
        }
        // Ultimate fallback: PB + microtime + random
        $micro = str_replace('.', '', (string)microtime(true));
        $rand = strtoupper(Str::random(4));
        return "PB{$micro}{$rand}";
    }

    /**
     * Event lain tidak perlu diisi untuk kasus ini.
     */
    public function created(ProductSubscription $productSubscription): void {}
    public function deleted(ProductSubscription $productSubscription): void {}
    public function restored(ProductSubscription $productSubscription): void {}
    public function forceDeleted(ProductSubscription $productSubscription): void {}
}
