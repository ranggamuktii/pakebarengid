<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\ProductSubscription;
use App\Services\MidtransService;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class MidtransController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected MidtransService $midtrans,
        protected BookingService $bookingService
    ) {}

    public function notify(Request $r)
    {
        $payload     = $r->all();
        $orderId     = (string)($payload['order_id']     ?? '');
        $statusCode  = (string)($payload['status_code']  ?? '');
        $grossAmount = (string)($payload['gross_amount'] ?? '');
        $signature   = (string)($payload['signature_key'] ?? '');

        if (!$this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signature)) {
            Log::warning('Midtrans signature mismatch', ['order_id' => $orderId]);
            return response()->json(['ok' => false], 403);
        }

        /** @var ProductSubscription|null $sub */
        $sub = ProductSubscription::where('gateway_order_id', $orderId)->first();
        if (!$sub) {
            return response()->json(['ok' => false], 404);
        }

        $this->midtrans->syncFromStatus($sub, (object) $payload);

        // Opsional: log-kan jika gross_amount berbeda dengan total_amount lokal (tidak menggagalkan)
        if (is_numeric($grossAmount)) {
            $webhookAmount = (int)round((float)$grossAmount);
            if ($sub->total_amount !== null && $webhookAmount !== (int)$sub->total_amount) {
                Log::warning('Midtrans gross amount mismatch', [
                    'order_id'       => $orderId,
                    'webhook_amount' => $webhookAmount,
                    'local_amount'   => (int)$sub->total_amount,
                ]);
            }
        }

        $txStatus = (string)($payload['transaction_status'] ?? '');
        if (in_array($txStatus, ['settlement', 'capture'], true) && !$sub->is_paid) {
            // Finalisasi satu pintu (idempotent)
            $this->bookingService->finalizePaidSubscription($sub, [
                // atribut tambahan jika mau menimpa/menyimpan sesuatu dari webhook
                'gateway_payment_type' => $payload['payment_type'] ?? null,
            ]);
        }

        return response()->json(['ok' => true]);
    }

    public function finish(Request $r)
    {
        $orderId = (string)$r->get('order_id', '');
        $sub = ProductSubscription::where('gateway_order_id', $orderId)->first();

        if (!$sub) {
            return redirect()->route('front.index')
                ->with('toast', [
                    'type' => 'warning',
                    'title' => 'Transaksi tidak ditemukan',
                    'message' => 'Silakan coba lagi.'
                ]);
        }

        // Tarik status terbaru dari Midtrans
        $status  = $this->midtrans->getStatus($orderId);
        $txStat  = (string)($status->transaction_status ?? '');
        $payType = (string)($status->payment_type ?? '');
        $gross   = (string)($status->gross_amount ?? '');
        $txId    = (string)($status->transaction_id ?? '');

        // Simpan jejak terbaru
        $this->midtrans->syncFromStatus($sub, $status);

        // Finalisasi satu pintu (idempotent)
        if (in_array($txStat, ['settlement', 'capture'], true) && !$sub->is_paid) {
            $this->bookingService->finalizePaidSubscription($sub, [
                'gateway_payment_type' => $payType,
            ]);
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

    public function status(ProductSubscription $productSubscription)
    {
        $this->authorize('view', $productSubscription);

        if (!$productSubscription->gateway_order_id) {
            return response()->json([
                'ok' => false,
                'message' => 'Order belum siap untuk dicek.',
            ], 422);
        }

        $status = $this->midtrans->getStatus($productSubscription->gateway_order_id);
        $this->midtrans->syncFromStatus($productSubscription, $status);

        $txStatus = (string) ($status->transaction_status ?? '');
        if (in_array($txStatus, ['settlement', 'capture'], true) && !$productSubscription->is_paid) {
            $this->bookingService->finalizePaidSubscription($productSubscription, [
                'gateway_payment_type' => $status->payment_type ?? $productSubscription->gateway_payment_type,
            ]);

            $productSubscription->refresh();
        }

        $redirect = null;

        if ($productSubscription->is_paid && $productSubscription->booking_trx_id) {
            $redirect = URL::temporarySignedRoute('front.check_booking_auto', now()->addDays(30), [
                'booking_trx_id' => $productSubscription->booking_trx_id,
            ]);
        }

        return response()->json([
            'ok'          => true,
            'status'      => $txStatus,
            'paymentType' => $status->payment_type ?? null,
            'isPaid'      => (bool) $productSubscription->is_paid,
            'redirect'    => $redirect,
        ]);
    }
}
