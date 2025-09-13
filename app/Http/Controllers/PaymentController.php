<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Services\Payments\DokuPaymentService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Models\ProductSubscription;

class PaymentController extends Controller
{
    public function create(Request $request, ProductSubscription $productSubscription, DokuPaymentService $gateway)

    {
        $validated = $request->validate(['amount' => ['required', 'integer', 'min:1000']]);

        return DB::transaction(function () use ($productSubscription, $validated, $gateway) {

            // $amount = (int) $request->input('amount', $productSubscription->price ?? 0);

            $payment = Payment::create([
                'product_subscription_id' => $productSubscription->id,
                'amount' => $validated['amount'],
                'request_id' => (string) \Illuminate\Support\Str::uuid(),
            ]);

            PaymentLog::create([
                'payment_id' => $payment->id,
                'phase' => 'request',
                'endpoint' => '/orders',
                'payload' => json_encode(['amount' => $payment->amount]),
            ]);

            $created = $gateway->createInvoice($payment);


            $payment->update([
                'external_ref' => $created['external_ref'] ?? null,
                'expired_at' => $created['expired_at'] ?? null,
            ]);

            return response()->json([
                'payment_id' => $payment->id,
                'redirect_url' => $created['redirect_url'] ?? null,
            ]);
        });
    }

    public function return(Request $request)
    {
        // Landing page after user paid/cancelled
        $paymentId = (int) ($request->query('ref'));
        $payment = Payment::with('productSubscription')->findOrFail($paymentId);


        return view('payments.return', compact('payment'));
    }
}
