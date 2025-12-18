<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\ProductSubscription;
use App\Services\MidtransService;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Http;

class MayarController extends Controller
{
    use AuthorizesRequests;

    protected $mayar;
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        // Resolve MidtransService from the container at runtime.
        $this->mayar = app(MidtransService::class);
        $this->bookingService = $bookingService;
    }

    /**
     * Webhook callback dari Mayar
     * Mendukung event: payment.received (Invoice paid) dan shipper.status
     * 
     * Payload structure dari webhook:
     * {
     *   "event": "payment.received",
     *   "data": {
     *     "id": "transaction-id",
     *     "transactionId": "transaction-id",
     *     "status": "SUCCESS",
     *     "transactionStatus": "paid",
     *     "amount": 15000,
     *     "customerName": "Customer Name",
     *     "customerEmail": "customer@email.com",
     *     "customerMobile": "08123456789",
     *     "productId": "product-uuid",
     *     "productName": "Product Name",
     *     "productType": "invoice",
     *     ...
     *   }
     * }
     */
    public function notify(Request $r)
    {

        // If migration switch is enabled, deprecate Mayar webhooks
        if (env('MIDTRANS_MIGRATION_ENABLED', false)) {
            Log::warning('Mayar webhook received but MIDTRANS_MIGRATION_ENABLED=true, ignoring');
            return response()->json(['ok' => false, 'message' => 'Mayar disabled, use Midtrans'], 410);
        }

        $payload = $r->all();
        Log::info('Mayar webhook received', ['payload' => $payload]);

        $event = $payload['event'] ?? null;
        $data = $payload['data'] ?? [];

        // Simpan log awal webhook
        $webhookLog = \App\Models\MayarWebhookLog::create([
            'event' => $event,
            'transaction_id' => $data['transactionId'] ?? null,
            'status' => $data['status'] ?? null,
            'payload' => $payload,
            'result' => null,
            'error_message' => null,
        ]);

        if (!$event || !$data) {
            Log::warning('Mayar webhook missing event/data', ['payload' => $payload]);
            $webhookLog->update([
                'result' => 'error',
                'error_message' => 'Invalid webhook structure',
            ]);
            return response()->json(['ok' => false, 'message' => 'Invalid webhook structure'], 400);
        }

        // Handle payment.received event
        if ($event === 'payment.received') {
            return $this->handlePaymentReceived($data);
        }

        // Handle other events (shipper.status, etc) - not implemented yet
        Log::info('Mayar webhook event not handled', ['event' => $event]);
        return response()->json(['ok' => true, 'message' => 'Event acknowledged but not processed']);
    }

    /**
     * Handle payment.received webhook event
     * Schema webhook: {event: "payment.received", data: {id, transactionId, status: "SUCCESS", transactionStatus: "paid", ...}}
     */
    private function handlePaymentReceived(array $data): \Illuminate\Http\JsonResponse
    {
        // Sesuai schema: data.transactionId adalah yang utama
        $transactionId = $data['transactionId'] ?? null;
        $paymentId = $data['id'] ?? null;
        $status = strtoupper($data['status'] ?? ''); // "SUCCESS"
        $transactionStatus = strtolower($data['transactionStatus'] ?? ''); // "paid" atau "settled"
        $amount = $data['amount'] ?? 0;
        $customerEmail = $data['customerEmail'] ?? null;

        // Logging webhook log instance
        $webhookLog = null;
        if (isset($data['webhook_log_id'])) {
            $webhookLog = \App\Models\MayarWebhookLog::find($data['webhook_log_id']);
        }

        if (!$transactionId) {
            Log::warning('Mayar webhook missing transaction ID', ['data' => $data]);
            if ($webhookLog) {
                $webhookLog->update([
                    'result' => 'error',
                    'error_message' => 'Missing transaction ID',
                ]);
            }
            return response()->json(['ok' => false, 'message' => 'Missing transaction ID'], 400);
        }

        Log::info('Processing payment.received webhook', [
            'transactionId' => $transactionId,
            'status' => $status,
            'transactionStatus' => $transactionStatus,
            'amount' => $amount,
        ]);

        // Gunakan transaction dan locking agar atomic
        $sub = null;
        \DB::transaction(function () use ($transactionId, &$sub) {
            $sub = ProductSubscription::where('gateway_transaction_id', $transactionId)->lockForUpdate()->first();
        });

        if (!$sub) {
            Log::warning('Mayar webhook: subscription not found', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'email' => $customerEmail,
            ]);
            if ($webhookLog) {
                $webhookLog->update([
                    'result' => 'error',
                    'error_message' => 'Subscription not found',
                ]);
            }
            return response()->json(['ok' => false, 'message' => 'Subscription not found'], 404);
        }

        // Bungkus proses update dan finalisasi dalam transaction agar atomic
        $result = \DB::transaction(function () use ($sub, $transactionId, $status, $transactionStatus, $amount, $data, $webhookLog) {
            // Update transaction ID jika belum ada
            if (!$sub->gateway_transaction_id) {
                $sub->gateway_transaction_id = $transactionId;
            }

            // Update status dari Mayar sesuai schema webhook
            $isPaid = $this->mayar->isPaid($status) || ($status === 'SUCCESS' && in_array($transactionStatus, ['paid', 'settled']));

            \Log::info('Mayar webhook debug', [
                'sub_id' => $sub->id,
                'is_paid_calc' => $isPaid,
                'sub_is_paid_db' => $sub->is_paid,
                'condition' => ($isPaid && !$sub->is_paid)
            ]);

            $sub->forceFill([
                'gateway_status' => $isPaid ? 'paid' : 'pending',
                'gateway_raw' => array_merge($sub->gateway_raw ?? [], $data),
            ])->save();

            // Finalisasi jika pembayaran berhasil (status: "SUCCESS" && transactionStatus: "paid")
            try {
                if ($isPaid && !$sub->is_paid) {
                    $this->bookingService->finalizePaidSubscription($sub, [
                        'gateway_payment_type' => $sub->gateway_payment_type ?? 'payment',
                    ]);
                    \Log::info('Mayar payment finalized from webhook', [
                        'booking_trx_id' => $sub->booking_trx_id,
                        'transaction_id' => $transactionId,
                        'status' => $status,
                        'transactionStatus' => $transactionStatus,
                    ]);
                }
                if ($webhookLog) {
                    $webhookLog->update([
                        'result' => 'success',
                        'error_message' => null,
                    ]);
                }
            } catch (\Throwable $e) {
                if ($webhookLog) {
                    $webhookLog->update([
                        'result' => 'error',
                        'error_message' => $e->getMessage(),
                    ]);
                }
                throw $e;
            }
            return true;
        });

        // Update transaction ID jika belum ada
        if (!$sub->gateway_transaction_id) {
            $sub->gateway_transaction_id = $transactionId;
        }

        // Update status dari Mayar sesuai schema webhook
        // Gunakan helper isPaid untuk cek status (support 'SUCCESS', 'paid', 'settled')
        $isPaid = $this->mayar->isPaid($status) || ($status === 'SUCCESS' && in_array($transactionStatus, ['paid', 'settled']));

        Log::info('Mayar webhook debug', [
            'sub_id' => $sub->id,
            'is_paid_calc' => $isPaid,
            'sub_is_paid_db' => $sub->is_paid,
            'condition' => ($isPaid && !$sub->is_paid)
        ]);

        $sub->forceFill([
            'gateway_status' => $isPaid ? 'paid' : 'pending',
            'gateway_raw' => array_merge($sub->gateway_raw ?? [], $data),
        ])->save();

        // Finalisasi jika pembayaran berhasil (status: "SUCCESS" && transactionStatus: "paid")
        if ($isPaid && !$sub->is_paid) {
            $this->bookingService->finalizePaidSubscription($sub, [
                'gateway_payment_type' => $sub->gateway_payment_type ?? 'payment',
            ]);

            Log::info('Mayar payment finalized from webhook', [
                'booking_trx_id' => $sub->booking_trx_id,
                'transaction_id' => $transactionId,
                'status' => $status,
                'transactionStatus' => $transactionStatus,
            ]);
        }

        return response()->json(['ok' => true, 'message' => 'Payment processed']);
    }

    /**
     * Halaman finish setelah pembayaran
     */
    public function finish(Request $r)
    {
        $referenceId = (string) $r->get('reference_id', '');
        $sub = ProductSubscription::where('gateway_order_id', $referenceId)->first();

        if (!$sub) {
            return redirect()->route('front.index')
                ->with('toast', [
                    'type' => 'warning',
                    'title' => 'Transaksi tidak ditemukan',
                    'message' => 'Silakan coba lagi.'
                ]);
        }

        // Tarik status terbaru dari Mayar
        if ($sub->gateway_transaction_id) {
            try {
                $status = $this->mayar->getStatus($sub->gateway_transaction_id);
                $this->mayar->syncFromStatus($sub, $status);

                // Finalisasi jika sudah paid
                if ($this->mayar->isPaid($status->status ?? '') && !$sub->is_paid) {
                    $this->bookingService->finalizePaidSubscription($sub, [
                        'gateway_payment_type' => 'qris',
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Mayar get status failed on finish page', [
                    'error' => $e->getMessage(),
                    'payment_id' => $sub->gateway_transaction_id,
                ]);
            }
        }

        // Variabel untuk view selesai
        $bookingTrxId = $sub->booking_trx_id;
        $autoUrl = URL::temporarySignedRoute('front.check_booking_auto', now()->addDays(30), [
            'booking_trx_id' => $bookingTrxId
        ]);
        $phone = $sub->phone;

        return view('booking.booking_finished', compact('sub'))
            ->with('productSubscription', $sub)
            ->with('bookingTrxId', $bookingTrxId)
            ->with('autoUrl', $autoUrl)
            ->with('phone', $phone);
    }

    /**
     * API endpoint untuk cek status pembayaran (polling dari frontend)
     * Menggunakan Invoice Detail API atau Transactions API
     */
    public function status(ProductSubscription $productSubscription)
    {
        $this->authorize('view', $productSubscription);

        try {
            // Jika ada gateway_transaction_id, cek detail invoice/payment
            if ($productSubscription->gateway_transaction_id) {
                try {
                    // Try to get invoice/payment detail
                    $endpoint = '/hl/v1/invoice/' . $productSubscription->gateway_transaction_id;
                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . config('services.mayar.api_key'),
                        'Accept' => 'application/json',
                    ])->get(config('services.mayar.base_url') . $endpoint);

                    if ($response->successful()) {
                        $result = $response->json();
                        $invoiceData = $result['data'] ?? [];

                        // Check if invoice is paid
                        $status = strtolower($invoiceData['status'] ?? '');
                        if (in_array($status, ['paid', 'settlement']) && !$productSubscription->is_paid) {
                            $this->bookingService->finalizePaidSubscription($productSubscription, [
                                'gateway_payment_type' => $productSubscription->gateway_payment_type ?? 'invoice',
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to get invoice detail', [
                        'error' => $e->getMessage(),
                        'transaction_id' => $productSubscription->gateway_transaction_id,
                    ]);
                }
            }

            // Fallback: Try provider-specific status retrieval.
            if (!$productSubscription->is_paid) {
                try {
                    // If underlying service exposes getTransactions (Mayar), keep old behavior
                    if (method_exists($this->mayar, 'getTransactions') && is_callable([$this->mayar, 'getTransactions'])) {
                        try {
                            $transactions = $this->mayar->getTransactions(1, 50);

                            foreach ($transactions as $tx) {
                                $txId = $tx['id'] ?? null;
                                $amount = $tx['credit'] ?? 0; // 'credit' adalah amount yang diterima
                                $status = strtolower($tx['status'] ?? '');

                                // Match by transaction ID only
                                $isMatch = false;
                                if ($txId && $txId === $productSubscription->gateway_transaction_id) {
                                    $isMatch = true;
                                }

                                if ($isMatch) {
                                    // Found matching transaction!
                                    if (is_callable([$this->mayar, 'syncFromStatus'])) {
                                        try {
                                            $this->mayar->syncFromStatus($productSubscription, (object) $tx);
                                        } catch (\Throwable $e) {
                                            Log::warning('Provider syncFromStatus failed during fallback', [
                                                'error' => $e->getMessage(),
                                                'subscription_id' => $productSubscription->id,
                                            ]);
                                        }
                                    }

                                    // Update transaction ID jika belum ada
                                    if (!$productSubscription->gateway_transaction_id && $txId) {
                                        $productSubscription->gateway_transaction_id = $txId;
                                        $productSubscription->save();
                                    }

                                    // Finalize jika settled
                                    if ($status === 'settled' && !$productSubscription->is_paid) {
                                        $this->bookingService->finalizePaidSubscription($productSubscription, [
                                            'gateway_payment_type' => $productSubscription->gateway_payment_type ?? 'qris',
                                        ]);
                                    }

                                    break;
                                }
                            }
                        } catch (\Throwable $e) {
                            Log::warning('getTransactions call failed or not supported by underlying service', [
                                'error' => $e->getMessage(),
                                'subscription_id' => $productSubscription->id,
                            ]);
                        }
                    }

                    // If the bound service supports getStatus (e.g., MidtransService), use it
                    elseif (method_exists($this->mayar, 'getStatus')) {
                        try {
                            $orderId = $productSubscription->gateway_order_id ?: $productSubscription->gateway_transaction_id;
                            if ($orderId) {
                                $status = $this->mayar->getStatus($orderId);
                                if (is_callable([$this->mayar, 'syncFromStatus'])) {
                                    try {
                                        $this->mayar->syncFromStatus($productSubscription, $status);
                                    } catch (\Throwable $e) {
                                        Log::warning('Provider syncFromStatus failed on getStatus fallback', [
                                            'error' => $e->getMessage(),
                                            'subscription_id' => $productSubscription->id,
                                        ]);
                                    }
                                }

                                $statusStr = strtolower($status->transaction_status ?? $status->status ?? '');
                                if ($this->mayar->isPaid($status->transaction_status ?? $status->status ?? '') && !$productSubscription->is_paid) {
                                    $this->bookingService->finalizePaidSubscription($productSubscription, [
                                        'gateway_payment_type' => $productSubscription->gateway_payment_type ?? 'qris',
                                    ]);
                                }
                            }
                        } catch (\Throwable $e) {
                            Log::warning('Failed to pull provider status during fallback', [
                                'error' => $e->getMessage(),
                                'subscription_id' => $productSubscription->id,
                            ]);
                        }
                    }
                } catch (\Throwable $e) {
                    Log::warning('Provider transaction fallback failed', [
                        'error' => $e->getMessage(),
                        'subscription_id' => $productSubscription->id,
                    ]);
                }
            }

            $productSubscription->refresh();

            $redirect = null;
            if ($productSubscription->is_paid && $productSubscription->booking_trx_id) {
                $redirect = URL::temporarySignedRoute('front.check_booking_auto', now()->addDays(30), [
                    'booking_trx_id' => $productSubscription->booking_trx_id,
                ]);
            }

            return response()->json([
                'ok' => true,
                'status' => $productSubscription->gateway_status ?? 'pending',
                'paymentType' => $productSubscription->gateway_payment_type ?? 'invoice',
                'isPaid' => (bool) $productSubscription->is_paid,
                'redirect' => $redirect,
            ]);
        } catch (\Exception $e) {
            Log::error('Mayar status check failed', [
                'error' => $e->getMessage(),
                'subscription_id' => $productSubscription->id,
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Gagal mengecek status pembayaran',
            ], 500);
        }
    }
}
