<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\ProductSubscription;
use App\Models\MidtransWebhookLog;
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

        // save log quickly (will be updated by queued job)
        $log = MidtransWebhookLog::create([
            'event' => 'midtrans.notification',
            'transaction_id' => $payload['transaction_id'] ?? $orderId,
            'status' => $payload['transaction_status'] ?? $statusCode,
            'payload' => $payload,
            'result' => 'queued',
        ]);

        // Verify signature quickly; reject if invalid
        if ($signature && ! $this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signature)) {
            Log::warning('Midtrans signature mismatch', ['order_id' => $orderId]);
            $log->update(['result' => 'error', 'error_message' => 'Invalid signature']);
            return response()->json(['ok' => false], 403);
        }

        // Dispatch processing to queue and return immediately
        try {
            \App\Jobs\ProcessMidtransNotification::dispatch($log->id, $payload)->onQueue('midtrans');
        } catch (\Throwable $e) {
            Log::error('Failed to dispatch Midtrans notification job', ['error' => $e->getMessage()]);
            $log->update(['result' => 'error', 'error_message' => 'dispatch_failed']);
            // Still return 200 to acknowledge webhook (Midtrans will retry); we log the failure for manual review
            return response()->json(['ok' => true]);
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

        $sub->loadMissing(['product']);

        // Tarik status terbaru dari Midtrans
        $status  = $this->midtrans->getStatus($orderId);
        $txStat  = (string)($status->transaction_status ?? '');
        $payType = (string)($status->payment_type ?? '');

        // Simpan jejak terbaru
        $this->midtrans->syncFromStatus($sub, $status);

        // Finalisasi satu pintu (idempotent)
        if (in_array($txStat, ['settlement', 'capture', 'success'], true) && !$sub->is_paid) {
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

    public function unfinish(Request $r)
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

        $sub->loadMissing(['product']);

        // Tarik status terbaru (jika bisa) untuk update snapshot
        try {
            $status = $this->midtrans->getStatus($orderId);
            $this->midtrans->syncFromStatus($sub, $status);
        } catch (\Throwable $e) {
            Log::warning('Midtrans unfinish: status fetch failed', ['order_id' => $orderId, 'error' => $e->getMessage()]);
        }

        return redirect()->route('front.booking', $sub->product?->slug ?? '')
            ->with('toast', [
                'type' => 'info',
                'title' => 'Pembayaran belum selesai',
                'message' => 'Kamu bisa lanjutkan pembayaran dari halaman checkout.'
            ]);
    }

    public function error(Request $r)
    {
        $orderId = (string)$r->get('order_id', '');
        $sub = ProductSubscription::where('gateway_order_id', $orderId)->first();

        if (!$sub) {
            return redirect()->route('front.index')
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Pembayaran gagal',
                    'message' => 'Transaksi tidak ditemukan. Silakan coba lagi.'
                ]);
        }

        $sub->loadMissing(['product']);

        try {
            $status = $this->midtrans->getStatus($orderId);
            $this->midtrans->syncFromStatus($sub, $status);
        } catch (\Throwable $e) {
            Log::warning('Midtrans error: status fetch failed', ['order_id' => $orderId, 'error' => $e->getMessage()]);
        }

        return redirect()->route('front.booking', $sub->product?->slug ?? '')
            ->with('toast', [
                'type' => 'error',
                'title' => 'Pembayaran gagal',
                'message' => 'Silakan coba lagi atau gunakan metode pembayaran lain.'
            ]);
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
        if (in_array($txStatus, ['settlement', 'capture', 'success'], true) && !$productSubscription->is_paid) {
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
