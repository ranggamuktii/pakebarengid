<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\ProductSubscription;
use App\Services\MayarService;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Http;

class MayarController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected MayarService $mayar,
        protected BookingService $bookingService
    ) {}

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
        $payload = $r->all();

        Log::info('Mayar webhook received', ['payload' => $payload]);

        // Mayar webhook structure: { "event": "...", "data": {...} }
        $event = $payload['event'] ?? null;
        $data = $payload['data'] ?? [];

        if (!$event || !$data) {
            Log::warning('Mayar webhook missing event/data', ['payload' => $payload]);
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
     */
    private function handlePaymentReceived(array $data): \Illuminate\Http\JsonResponse
    {
        $transactionId = $data['transactionId'] ?? $data['id'] ?? null;
        $status = strtolower($data['status'] ?? '');
        $transactionStatus = strtolower($data['transactionStatus'] ?? '');
        $amount = $data['amount'] ?? 0;
        $customerEmail = $data['customerEmail'] ?? null;
        $productId = $data['productId'] ?? null;

        if (!$transactionId) {
            Log::warning('Mayar webhook missing transaction ID', ['data' => $data]);
            return response()->json(['ok' => false, 'message' => 'Missing transaction ID'], 400);
        }

        /** @var ProductSubscription|null $sub */
        // Try to find subscription by:
        // 1. gateway_transaction_id
        // 2. amount + email + recent + unpaid
        $sub = ProductSubscription::where('gateway_transaction_id', $transactionId)
            ->orWhere(function ($q) use ($amount, $customerEmail) {
                $q->where('total_amount', $amount)
                    ->where('email', $customerEmail)
                    ->where('is_paid', false)
                    ->where('payment_gateway', 'mayar')
                    ->where('created_at', '>=', now()->subDays(3));
            })
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$sub) {
            Log::warning('Mayar webhook: subscription not found', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'email' => $customerEmail,
            ]);
            return response()->json(['ok' => false, 'message' => 'Subscription not found'], 404);
        }

        // Update gateway transaction ID jika belum ada
        if (!$sub->gateway_transaction_id) {
            $sub->gateway_transaction_id = $transactionId;
        }

        // Update status dari Mayar
        $sub->forceFill([
            'gateway_status' => $transactionStatus === 'paid' || $status === 'success' ? 'paid' : 'pending',
            'gateway_raw' => $data,
        ])->save();

        // Finalisasi jika pembayaran berhasil
        if (in_array($transactionStatus, ['paid', 'settlement']) || $status === 'SUCCESS') {
            if (!$sub->is_paid) {
                $this->bookingService->finalizePaidSubscription($sub, [
                    'gateway_payment_type' => $sub->gateway_payment_type ?? 'invoice',
                ]);

                Log::info('Mayar payment finalized from webhook', [
                    'booking_trx_id' => $sub->booking_trx_id,
                    'transaction_id' => $transactionId,
                    'event' => 'payment.received',
                ]);
            }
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
                if (($status->status ?? '') === 'paid' && !$sub->is_paid) {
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

            // Fallback: Check dari transactions list (bisa match berdasarkan amount)
            if (!$productSubscription->is_paid) {
                $transactions = $this->mayar->getTransactions(1, 50);

                foreach ($transactions as $tx) {
                    $txId = $tx['id'] ?? null;
                    $amount = $tx['credit'] ?? 0; // 'credit' adalah amount yang diterima
                    $status = strtolower($tx['status'] ?? '');

                    // Match by transaction ID OR (amount + recent time)
                    $isMatch = false;
                    if ($txId && $txId === $productSubscription->gateway_transaction_id) {
                        $isMatch = true;
                    } elseif (
                        $amount == $productSubscription->total_amount &&
                        !$productSubscription->is_paid &&
                        $productSubscription->created_at->diffInHours(now()) < 24
                    ) {
                        $isMatch = true;
                    }

                    if ($isMatch) {
                        // Found matching transaction!
                        $this->mayar->syncFromStatus($productSubscription, (object) $tx);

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
