<?php

namespace App\Services;

use App\Models\ProductSubscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MayarService
{
    protected string $apiKey;
    protected string $secretKey;
    protected string $baseUrl;
    protected bool $isProduction;

    public function __construct()
    {
        $this->apiKey = config('services.mayar.api_key');
        $this->secretKey = config('services.mayar.secret_key');
        $this->baseUrl = config('services.mayar.base_url');
        $this->isProduction = (bool) config('services.mayar.is_production', false);
    }

    /**
     * Format phone number untuk Mayar API
     * Mayar menerima format: 08xxx atau 628xxx
     */
    private function formatPhoneNumber(string $phone): string
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Ensure it starts with correct format
        if (substr($phone, 0, 1) === '8') {
            $phone = '0' . $phone; // 8xxx -> 08xxx
        } elseif (substr($phone, 0, 3) === '+62') {
            $phone = '0' . substr($phone, 3); // +628xxx -> 08xxx
        } elseif (substr($phone, 0, 2) === '62') {
            $phone = '0' . substr($phone, 2); // 628xxx -> 08xxx
        }

        return $phone;
    }

    /**
     * Membuat payment request dengan data customer lengkap (BUKAN invoice/create, tapi payment/create)
     * Customer data (name, email, mobile) WAJIB ada di payload menurut dokumentasi Mayar
     * Webhook akan men-trigger event payment.received saat customer membayar
     * 
     * @param ProductSubscription $subscription
     * @return array
     */
    public function createInvoice(ProductSubscription $subscription): array
    {
        try {
            $product = $subscription->product;
            $expiresAt = now()->addHours(24); // Payment expired 24 jam

            // MAYAR API: POST /hl/v1/payment/create (BUKAN /invoice/create)
            // Customer data WAJIB ada untuk dapat menerima webhook notification
            $payload = [
                'name' => "Order #{$subscription->id} - {$product->name}",
                'email' => $subscription->email,
                'mobile' => $this->formatPhoneNumber($subscription->phone),
                'amount' => (int) $subscription->total_amount,
                'redirectUrl' => route('mayar.finish') . '?order_id=' . $subscription->id,
                'description' => "order_id={$subscription->id};booking_trx_id={$subscription->booking_trx_id};product_slug={$product->slug}",
                'expiredAt' => $expiresAt->toIso8601String(),
            ];

            Log::info('Mayar Payment API request', [
                'url' => $this->baseUrl . '/hl/v1/payment/create',
                'payload' => $payload,
                'booking_trx_id' => $subscription->booking_trx_id,
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/hl/v1/payment/create', $payload);

            if (!$response->successful()) {
                Log::error('Mayar Payment API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'booking_trx_id' => $subscription->booking_trx_id,
                ]);
                throw new \Exception('Gagal membuat payment: ' . $response->body());
            }

            $result = $response->json();
            $data = $result['data'] ?? [];

            // Response structure sesuai schema:
            // {
            //   "statusCode": 200,
            //   "messages": "success",
            //   "data": {
            //     "id": "payment-uuid",
            //     "transactionId": "transaction-uuid",
            //     "link": "https://merchant.mayar.link/invoices/xxx"
            //   }
            // }

            $paymentId = $data['id'] ?? null;
            $transactionId = $data['transactionId'] ?? null;
            $paymentLink = $data['link'] ?? null;

            if (!$paymentId || !$transactionId || !$paymentLink) {
                throw new \Exception('Payment ID/Transaction ID/Link tidak ditemukan di response Mayar');
            }

            // Update subscription dengan data dari Mayar
            $subscription->forceFill([
                'payment_gateway' => 'mayar',
                'gateway_payment_type' => 'payment',
                'gateway_status' => 'pending',
                'gateway_transaction_id' => $transactionId, // Ini yang dipakai untuk matching webhook
                'gateway_order_id' => $paymentId, // Simpan payment ID juga
                'gateway_gross_amount' => (int) $subscription->total_amount,
                'qris_url' => $paymentLink, // Payment link untuk redirect
                'qris_actions' => [
                    [
                        'name' => 'payment-link',
                        'url' => $paymentLink,
                        'method' => 'GET',
                    ]
                ],
                'qris_expires_at' => $expiresAt,
                'gateway_raw' => $data,
            ])->save();

            Log::info('Mayar Payment created', [
                'payment_id' => $paymentId,
                'transaction_id' => $transactionId,
                'link' => $paymentLink,
                'booking_trx_id' => $subscription->booking_trx_id,
            ]);

            return [
                'response' => (object) $data,
                'payment_id' => $paymentId,
                'transaction_id' => $transactionId,
                'payment_link' => $paymentLink,
                'qr_url' => $paymentLink, // Backward compatibility
                'expires_at' => $expiresAt,
                'actions' => [
                    [
                        'name' => 'payment-link',
                        'url' => $paymentLink,
                        'method' => 'GET',
                    ]
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Mayar createInvoice failed', [
                'error' => $e->getMessage(),
                'booking_trx_id' => $subscription->booking_trx_id,
            ]);
            throw $e;
        }
    }

    /**
     * Membuat pembayaran QRIS menggunakan Dynamic QR Code
     * Customer data tidak terkirim ke Mayar, tapi tersimpan di database kita
     * 
     * @param ProductSubscription $subscription
     * @return array
     */
    public function createQrisCharge(ProductSubscription $subscription): array
    {
        try {
            // Mayar Dynamic QR: POST /hl/v1/qrcode/create
            $payload = [
                'amount' => (int) $subscription->total_amount,
            ];

            Log::info('Mayar Dynamic QR request', [
                'url' => $this->baseUrl . '/hl/v1/qrcode/create',
                'payload' => $payload,
                'booking_trx_id' => $subscription->booking_trx_id,
                'customer' => [
                    'name' => $subscription->name,
                    'email' => $subscription->email,
                    'phone' => $subscription->phone,
                ],
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/hl/v1/qrcode/create', $payload);

            if (!$response->successful()) {
                Log::error('Mayar Dynamic QR error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'booking_trx_id' => $subscription->booking_trx_id,
                ]);
                throw new \Exception('Gagal membuat QR Code: ' . $response->body());
            }

            $result = $response->json();
            $data = $result['data'] ?? [];

            $qrUrl = $data['url'] ?? null;
            $transactionId = $data['id'] ?? null; // Mayar QR ID
            $amount = $data['amount'] ?? $subscription->total_amount;
            $expiresAt = now()->addMinutes(15);

            if (!$qrUrl) {
                throw new \Exception('QR URL tidak ditemukan di response Mayar');
            }

            // Update subscription dengan QR code
            $subscription->forceFill([
                'payment_gateway' => 'mayar',
                'gateway_payment_type' => 'qris',
                'gateway_status' => 'pending',
                'gateway_transaction_id' => $transactionId ?? $subscription->gateway_order_id, // Simpan ID dari Mayar
                'gateway_order_id' => $subscription->gateway_order_id,
                'gateway_gross_amount' => (int) $amount,
                'qris_url' => $qrUrl,
                'qris_actions' => [
                    [
                        'name' => 'qr-code',
                        'url' => $qrUrl,
                        'method' => 'GET',
                    ]
                ],
                'qris_expires_at' => $expiresAt,
                'gateway_raw' => $data,
            ])->save();

            Log::info('Mayar QR created', [
                'qr_url' => $qrUrl,
                'amount' => $amount,
                'booking_trx_id' => $subscription->booking_trx_id,
            ]);

            return [
                'response' => (object) $data,
                'qr_url' => $qrUrl,
                'qr_string' => null,
                'payment_id' => $subscription->gateway_order_id,
                'expires_at' => $expiresAt,
                'actions' => [
                    [
                        'name' => 'qr-code',
                        'url' => $qrUrl,
                        'method' => 'GET',
                    ]
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Mayar createQrisCharge failed', [
                'error' => $e->getMessage(),
                'booking_trx_id' => $subscription->booking_trx_id,
            ]);
            throw $e;
        }
    }

    /**
     * Cek apakah status pembayaran dianggap lunas
     * 
     * @param string $status
     * @return bool
     */
    public function isPaid(string $status): bool
    {
        return in_array(strtolower($status), ['paid', 'settled', 'success']);
    }

    /**
     * Cek status pembayaran dari Mayar
     * GET /hl/v1/payment/{id}
     * 
     * @param string $paymentId
     * @return object
     */
    public function getStatus(string $paymentId): object
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/hl/v1/payment/' . $paymentId);

            if (!$response->successful()) {
                Log::error('Mayar get status error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'payment_id' => $paymentId,
                ]);
                throw new \Exception('Gagal mendapatkan status pembayaran');
            }

            $result = $response->json();
            return (object) ($result['data'] ?? $result);
        } catch (\Exception $e) {
            Log::error('Mayar getStatus failed', [
                'error' => $e->getMessage(),
                'payment_id' => $paymentId,
            ]);
            throw $e;
        }
    }

    /**
     * Verifikasi signature webhook dari Mayar
     * 
     * @param array $payload
     * @param string $signature
     * @return bool
     */
    public function verifySignature(array $payload, string $signature): bool
    {
        // Mayar menggunakan HMAC SHA256 untuk signature
        $data = json_encode($payload);
        $calculatedSignature = hash_hmac('sha256', $data, $this->secretKey);

        return hash_equals($calculatedSignature, $signature);
    }

    /**
     * Get semua transaksi dari Mayar (unified endpoint)
     * GET /hl/v1/transactions
     * 
     * @param int $page
     * @param int $pageSize
     * @return array
     */
    public function getTransactions(int $page = 1, int $pageSize = 20): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/hl/v1/transactions', [
                'page' => $page,
                'pageSize' => $pageSize,
            ]);

            if (!$response->successful()) {
                Log::error('Mayar get transactions error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new \Exception('Gagal mendapatkan transaksi');
            }

            $result = $response->json();
            return $result['data'] ?? [];
        } catch (\Exception $e) {
            Log::error('Mayar getTransactions failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Update subscription berdasarkan status dari Mayar
     * 
     * @param ProductSubscription $subscription
     * @param object $status
     * @return void
     */
    public function syncFromStatus(ProductSubscription $subscription, object $status): void
    {
        $raw = json_decode(json_encode($status), true) ?? [];

        // Mayar status: settled, pending, expired, cancelled
        $mayarStatus = strtolower($raw['status'] ?? 'pending');

        // Map Mayar status to our status
        $ourStatus = match ($mayarStatus) {
            'settled', 'paid', 'success' => 'paid',
            'pending' => 'pending',
            'expired' => 'expired',
            'cancelled' => 'cancelled',
            default => 'pending',
        };

        $subscription->forceFill([
            'gateway_status' => $ourStatus,
            'gateway_transaction_id' => $raw['id'] ?? $subscription->gateway_transaction_id,
            'gateway_payment_type' => 'qris',
            'gateway_gross_amount' => isset($raw['credit']) ? (int) $raw['credit'] : $subscription->gateway_gross_amount,
            'gateway_raw' => $raw,
        ]);

        // Jika status = settled/paid/success, update is_paid
        if (in_array($mayarStatus, ['settled', 'paid', 'success'])) {
            $subscription->is_paid = true;
        }

        $subscription->save();
    }

    /**
     * Get daftar transaksi yang belum dibayar
     * DEPRECATED: Gunakan getTransactions() untuk semua transaksi
     * 
     * @param int $page
     * @param int $pageSize
     * @return array
     */
    public function getUnpaidTransactions(int $page = 1, int $pageSize = 10): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/hl/v1/transactions/unpaid', [
                'page' => $page,
                'pageSize' => $pageSize,
            ]);

            if (!$response->successful()) {
                Log::error('Mayar get unpaid transactions error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new \Exception('Gagal mendapatkan transaksi unpaid');
            }

            $result = $response->json();
            return $result['data'] ?? [];
        } catch (\Exception $e) {
            Log::error('Mayar getUnpaidTransactions failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get daftar transaksi yang sudah dibayar
     * GET /hl/v1/transactions/paid
     * 
     * @param int $page
     * @param int $pageSize
     * @return array
     */
    public function getPaidTransactions(int $page = 1, int $pageSize = 10): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/hl/v1/transactions/paid', [
                'page' => $page,
                'pageSize' => $pageSize,
            ]);

            if (!$response->successful()) {
                Log::error('Mayar get paid transactions error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new \Exception('Gagal mendapatkan transaksi paid');
            }

            $result = $response->json();
            return $result['data'] ?? [];
        } catch (\Exception $e) {
            Log::error('Mayar getPaidTransactions failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get saldo akun Mayar
     * GET /hl/v1/balance
     * 
     * @return array
     */
    public function getBalance(): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/hl/v1/balance');

            if (!$response->successful()) {
                Log::error('Mayar get balance error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new \Exception('Gagal mendapatkan balance');
            }

            $result = $response->json();
            return $result['data'] ?? [];
        } catch (\Exception $e) {
            Log::error('Mayar getBalance failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Sinkronisasi semua transaksi unpaid dengan database
     * Cocokkan berdasarkan amount dan update status yang sudah dibayar
     * 
     * @return array ['synced' => int, 'paid' => int, 'errors' => int]
     */
    public function syncUnpaidTransactions(): array
    {
        try {
            $stats = ['synced' => 0, 'paid' => 0, 'errors' => 0];
            $page = 1;
            $pageSize = 50;

            do {
                $unpaidTxs = $this->getUnpaidTransactions($page, $pageSize);

                foreach ($unpaidTxs as $tx) {
                    try {
                        // Cari subscription berdasarkan gateway_order_id atau amount + user_id
                        $subscription = ProductSubscription::where('gateway_order_id', $tx['referenceId'] ?? null)
                            ->orWhere(function ($q) use ($tx) {
                                $q->where('total_amount', $tx['amount'])
                                    ->where('is_paid', false)
                                    ->whereNotNull('qris_url');
                            })
                            ->first();

                        if ($subscription) {
                            $subscription->update([
                                'gateway_status' => 'unpaid',
                                'gateway_transaction_id' => $tx['id'] ?? $subscription->gateway_transaction_id,
                                'gateway_raw' => $tx,
                            ]);
                            $stats['synced']++;
                        }
                    } catch (\Exception $e) {
                        Log::error('Mayar sync transaction error', [
                            'tx' => $tx,
                            'error' => $e->getMessage(),
                        ]);
                        $stats['errors']++;
                    }
                }

                $page++;
            } while (count($unpaidTxs) === $pageSize);

            // Juga cek paid transactions untuk update yang baru dibayar
            $page = 1;
            do {
                $paidTxs = $this->getPaidTransactions($page, $pageSize);

                foreach ($paidTxs as $tx) {
                    try {
                        $subscription = ProductSubscription::where('gateway_order_id', $tx['referenceId'] ?? null)
                            ->orWhere(function ($q) use ($tx) {
                                $q->where('total_amount', $tx['amount'])
                                    ->where('is_paid', false)
                                    ->whereNotNull('qris_url');
                            })
                            ->first();

                        if ($subscription && !$subscription->is_paid) {
                            $subscription->update([
                                'is_paid' => true,
                                'gateway_status' => 'paid',
                                'gateway_transaction_id' => $tx['id'] ?? $subscription->gateway_transaction_id,
                                'gateway_raw' => $tx,
                            ]);
                            $stats['paid']++;
                            $stats['synced']++;
                        }
                    } catch (\Exception $e) {
                        Log::error('Mayar sync paid transaction error', [
                            'tx' => $tx,
                            'error' => $e->getMessage(),
                        ]);
                        $stats['errors']++;
                    }
                }

                $page++;
            } while (count($paidTxs) === $pageSize);

            Log::info('Mayar sync completed', $stats);
            return $stats;
        } catch (\Exception $e) {
            Log::error('Mayar syncUnpaidTransactions failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
