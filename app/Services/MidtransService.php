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
                'order_id'     => $sub->gateway_order_id,
                'gross_amount' => (int) $sub->total_amount,
            ],
            'customer_details' => [
                'first_name' => $sub->name,
                'email'      => $sub->email,
                'phone'      => $sub->phone,
            ],
            // Samakan item_details dengan gross_amount (atau pakai per-seat + quantity)
            'item_details' => [[
                'id'       => (string) $sub->product_id,
                'price'    => (int) $sub->total_amount,
                'quantity' => 1,
                'name'     => substr($sub->product?->name ?? 'Paket', 0, 50),
            ]],
            'enabled_payments' => $enabled ?: null,
            'callbacks' => [
                'finish' => route('midtrans.finish'),
            ],
            'expiry' => [
                'unit'     => 'minute',
                'duration' => 15, // sesuai flow kamu
            ],
        ];

        $snapResponse = Snap::createTransaction($params); // ->token & ->redirect_url
        return [$snapResponse->token, $snapResponse->redirect_url];
    }

    private function mapEnabledPayments(string $method): array
    {
        return match ($method) {
            'qris'               => ['qris'],
            'va_bca'             => ['bca_va'],
            'va_bri'             => ['bri_va'],
            'va_bni'             => ['bni_va'],
            'va_mandiri'         => ['echannel'],
            'ewallet_gopay'      => ['gopay'],
            'ewallet_dana'       => ['qris'],
            'ewallet_ovo'        => ['qris'],
            'ewallet_shopeepay'  => ['shopeepay'],
            'alfamart'           => ['alfamart'],
            'indomaret'          => ['indomaret'],
            default              => [],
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
        return hash_equals($check, $signatureKey);
    }
}
