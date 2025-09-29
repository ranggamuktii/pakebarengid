<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductSubscription;
use App\Services\MidtransService;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class MidtransController extends Controller
{
    public function __construct(
        protected MidtransService $midtrans,
        protected BookingService $bookingService
    ) {}

    public function notify(Request $r)
    {
        $payload = $r->all();

        $orderId     = (string) ($payload['order_id']     ?? '');
        $statusCode  = (string) ($payload['status_code']  ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature   = (string) ($payload['signature_key'] ?? '');

        if (!$this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signature)) {
            Log::warning('Midtrans signature mismatch', ['order_id' => $orderId]);
            return response()->json(['ok' => false], 403);
        }

        /** @var ProductSubscription|null $sub */
        $sub = ProductSubscription::where('gateway_order_id', $orderId)->first();
        if (!$sub) return response()->json(['ok' => false], 404);

        // Update status
        $sub->update([
            'gateway_status'         => $payload['transaction_status'] ?? null,
            'gateway_transaction_id' => $payload['transaction_id'] ?? null,
            'gateway_payment_type'   => $payload['payment_type'] ?? null,
            'gateway_gross_amount'   => isset($payload['gross_amount']) ? (int) $payload['gross_amount'] : null,
            'gateway_raw'            => $payload,
        ]);

        // Tandai lunas (settlement / capture)
        if (in_array($payload['transaction_status'] ?? '', ['settlement', 'capture'], true)) {
            if (!$sub->is_paid) {
                $sub->is_paid = true;
                $sub->paid_at = now();
                $sub->save();

                // tempatkan ke grup (pakai helper public yang sudah ada)
                if ($sub->product_package_id) {
                    $this->bookingService->placeToGroupByPackage($sub->id, $sub->product_package_id);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    public function finish(Request $r)
    {
        $orderId = (string) $r->get('order_id', '');
        $sub = ProductSubscription::where('gateway_order_id', $orderId)->first();

        if (!$sub) {
            return redirect()->route('front.index')
                ->with('toast', ['type' => 'warning', 'title' => 'Transaksi tidak ditemukan', 'message' => 'Silakan coba lagi.']);
        }

        // 🔎 Ambil status terbaru dari Midtrans (aman, pakai server key)
        $status = $this->midtrans->getStatus($orderId);
        $txStatus   = (string)($status->transaction_status ?? '');
        $paymentTyp = (string)($status->payment_type ?? '');
        $gross      = (string)($status->gross_amount ?? '');
        $txId       = (string)($status->transaction_id ?? null);

        // Simpan jejak terakhir
        $sub->gateway_status         = $txStatus;
        $sub->gateway_payment_type   = $paymentTyp;
        $sub->gateway_transaction_id = $txId;
        $sub->gateway_gross_amount   = is_numeric($gross) ? (int)round((float)$gross) : null;
        $sub->gateway_raw            = (array)$status;

        // Kalau sudah settlement/capture → tandai lunas
        if (in_array($txStatus, ['settlement', 'capture'], true)) {
            if (!$sub->is_paid) {
                $sub->is_paid = true;
                $sub->paid_at = now();
                $sub->save();

                // tempatkan ke grup (pakai helper kamu)
                if ($sub->product_package_id) {
                    $this->bookingService->placeToGroupByPackage($sub->id, $sub->product_package_id);
                }
            } else {
                $sub->save();
            }
        } else {
            $sub->save();
        }

        // Siapkan variabel untuk view selesai (punya auto-redirect 5 detik)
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
}
