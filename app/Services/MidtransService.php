<?php

namespace App\Services;

use App\Models\ProductSubscription;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        MidtransConfig::$serverKey    = config('services.midtrans.server_key');
        MidtransConfig::$isProduction = (bool) config('services.midtrans.is_production', false);
        MidtransConfig::$isSanitized  = true;
        MidtransConfig::$is3ds        = true; // aman walau tidak pakai CC
    }

    public function getStatus(string $orderId): object
    {
        // Config sudah di-setup di __construct
        return (object) Transaction::status($orderId);
    }

    /**
     * Buat transaksi Snap dan kembalikan [token, redirect_url].
     * $method adalah id yang kamu kirim dari UI (qris, va_bca, ewallet_gopay, dll).
     */
    public function createSnapForSubscription(ProductSubscription $sub, string $method): array
    {
        $enabled = $this->mapEnabledPayments($method);

        $params = [
            'transaction_details' => [
                'order_id'     => $sub->gateway_order_id,  // sudah kamu simpan di subscription
                'gross_amount' => (int) $sub->total_amount,
            ],
            'customer_details' => [
                'first_name' => $sub->name,
                'email'      => $sub->email,
                'phone'      => $sub->phone,
            ],
            'item_details' => [[
                'id'       => (string) $sub->product_id,
                'price'    => (int) $sub->price,
                'quantity' => 1,
                'name'     => substr($sub->product?->name ?? 'Paket', 0, 50),
            ]],
            // batasi pilihan sesuai radio yang dipilih user
            'enabled_payments' => $enabled ?: null,
            'callbacks' => [
                // optional: set di MAP juga
                'finish' => route('midtrans.finish'),
            ],
            // opsional: custom expiry, dsb.
        ];

        $snapResponse = Snap::createTransaction($params); // punya ->token & ->redirect_url
        return [$snapResponse->token, $snapResponse->redirect_url];
    }

    private function mapEnabledPayments(string $method): array
    {
        // mapping ke key Snap (bca_va, bri_va, gopay, shopeepay, qris, alfamart, indomaret, echannel (Mandiri))
        return match ($method) {
            'qris'          => ['qris'],         // QRIS (bisa dibayar OVO/DANA/GoPay/LinkAja via QR). :contentReference[oaicite:2]{index=2}
            'va_bca'        => ['bca_va'],
            'va_bri'        => ['bri_va'],
            'va_bni'        => ['bni_va'],
            'va_mandiri'    => ['echannel'],     // Mandiri bill payment
            'ewallet_gopay' => ['gopay'],
            'ewallet_dana'  => ['qris'],         // DANA via QRIS
            'ewallet_ovo'   => ['qris'],         // OVO via QRIS (direct OVO by Snap tidak selalu tersedia)
            'ewallet_shopeepay' => ['shopeepay'],
            'alfamart'      => ['alfamart'],
            'indomaret'     => ['indomaret'],
            default         => [],               // fallback: biarkan Snap tampilkan semua yg aktif
        };
    }

    /**
     * Verifikasi signature notifikasi Midtrans.
     * Rumus: SHA512(order_id + status_code + gross_amount + server_key)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('services.midtrans.server_key');
        $check = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($check, $signatureKey); // sesuai dokumen Midtrans. :contentReference[oaicite:3]{index=3}
    }
}
