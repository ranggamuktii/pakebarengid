<?php

namespace App\Services;

use App\Models\ProductSubscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\CoreApi;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        MidtransConfig::$serverKey    = config('services.midtrans.server_key');
        MidtransConfig::$isProduction = (bool) config('services.midtrans.is_production', false);
        MidtransConfig::$isSanitized  = true;
        MidtransConfig::$is3ds        = true;
    }

    public function createQrisCharge(ProductSubscription $subscription): array
    {
        $params = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id'     => $subscription->gateway_order_id,
                'gross_amount' => (int) $subscription->total_amount,
            ],
            'item_details' => [[
                'id'       => (string) $subscription->product_id,
                'price'    => (int) $subscription->total_amount,
                'quantity' => 1,
                'name'     => Str::limit($subscription->product?->name ?? 'Paket', 50, ''),
            ]],
            'customer_details' => [
                'first_name' => $subscription->name,
                'email'      => $subscription->email,
                'phone'      => $subscription->phone,
            ],
            'qris' => [
                'acquirer' => config('services.midtrans.qris_acquirer', 'gopay'),
            ],
            'expiry' => [
                'unit'     => 'minute',
                'duration' => 15,
            ],
        ];

        $response = CoreApi::charge($params);
        $actions  = collect(data_get($response, 'actions', []))
            ->map(fn($action) => (array) $action)
            ->values()
            ->all();

        $qrUrl    = $this->extractQrUrl($actions);
        $expires  = $this->resolveExpiryTimestamp($response);
        $rawArray = json_decode(json_encode($response), true) ?? [];

        $subscription->forceFill([
            'payment_gateway'      => 'midtrans-core',
            'gateway_payment_type' => 'qris',
            'gateway_status'       => $rawArray['transaction_status'] ?? null,
            'gateway_transaction_id' => $rawArray['transaction_id'] ?? null,
            'gateway_gross_amount' => isset($rawArray['gross_amount']) ? (int) round((float) $rawArray['gross_amount']) : (int) $subscription->total_amount,
            'qris_url'             => $qrUrl,
            'qris_actions'         => $actions,
            'qris_expires_at'      => $expires,
            'gateway_raw'          => $rawArray,
        ])->save();

        return [
            'response'   => $response,
            'qr_url'     => $qrUrl,
            'actions'    => $actions,
            'expires_at' => $expires,
        ];
    }

    public function getStatus(string $orderId): object
    {
        return (object) Transaction::status($orderId);
    }

    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('services.midtrans.server_key');
        $check     = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($check, $signatureKey);
    }

    /**
     * Update snapshot kolom gateway_* dan QR ketika status ditarik ulang.
     */
    public function syncFromStatus(ProductSubscription $subscription, object $status): void
    {
        $raw = json_decode(json_encode($status), true) ?? [];

        // Extract issuer from Midtrans response (e.g., "gopay", "dana", "shopeepay", etc.)
        $issuer = $raw['issuer'] ?? null;

        // If issuer is not directly available, try to get it from payment_type or other fields
        if (!$issuer && isset($raw['payment_type']) && $raw['payment_type'] === 'qris') {
            // For QRIS payments, the issuer might be in acquirer field or other nested fields
            $issuer = $raw['acquirer'] ?? null;
        }

        $subscription->forceFill([
            'gateway_status'         => $raw['transaction_status'] ?? null,
            'gateway_transaction_id' => $raw['transaction_id'] ?? null,
            'gateway_payment_type'   => $raw['payment_type'] ?? $subscription->gateway_payment_type,
            'gateway_gross_amount'   => isset($raw['gross_amount']) ? (int) round((float) $raw['gross_amount']) : $subscription->gateway_gross_amount,
            'issuer'                 => $issuer,
            'gateway_raw'            => $raw,
        ])->save();
    }

    private function extractQrUrl(array $actions): ?string
    {
        foreach ($actions as $action) {
            $name = $action['name'] ?? '';
            if (in_array($name, ['generate-qr-code', 'generate-qr-code-v2', 'qr-code'], true)) {
                return $action['url'] ?? null;
            }
        }

        return null;
    }

    private function resolveExpiryTimestamp(object $response): ?Carbon
    {
        $explicit = data_get($response, 'expiry_time') ?? data_get($response, 'expiry.time');
        if ($explicit) {
            return Carbon::parse($explicit);
        }

        $duration = (int) data_get($response, 'expiry.duration', 15);
        $unit     = strtolower((string) data_get($response, 'expiry.unit', 'minute'));

        return match ($unit) {
            'hour', 'hours'   => now()->addHours($duration ?: 1),
            'day', 'days'     => now()->addDays($duration ?: 1),
            default           => now()->addMinutes($duration ?: 15),
        };
    }
}
