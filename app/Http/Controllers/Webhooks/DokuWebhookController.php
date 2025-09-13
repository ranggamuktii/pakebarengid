<?php

namespace App\Http\Controllers\Webhooks;

use App\Enums\PaymentStatus;
use App\Events\PaymentPaid;
use App\Http\Controllers\Controller;
use App\Jobs\AssignMemberToGroup;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Models\WebhookCall;
use App\Services\Payments\DokuPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokuWebhookController extends Controller
{
    public function __invoke(Request $request, DokuPaymentService $gateway)
    {

        // Idempotency using request id
        $requestId = $request->header('Request-Id') ?? ($request->input('request_id') ?? '');


        $already = WebhookCall::query()->where('request_id', $requestId)->first();
        if ($already && $already->processed_at) {
            return response()->json(['ok' => true]);
        }


        $call = $already ?: WebhookCall::create([
            'provider' => 'doku',
            'request_id' => $requestId,
            'payload' => $request->getContent(),
            'signature' => $request->header('Signature'),
        ]);

        if (! $gateway->verifyWebhook($request)) {
            $call->result = 'invalid-signature';
            $call->processed_at = now();
            $call->save();
            return response()->json(['error' => 'invalid-signature'], 400);
        }


        $data = $gateway->parseWebhook($request);

        /** @var Payment $payment */
        $payment = Payment::query()->where('external_ref', $data['external_ref'] ?? '')->firstOrFail();


        DB::transaction(function () use ($payment, $data, $call) {
            $payment->status = $data['status'];
            if ($payment->status === PaymentStatus::PAID) {
                $payment->paid_at = $data['paid_at'] ?? now();
            }
            $payment->save();


            PaymentLog::create([
                'payment_id' => $payment->id,
                'phase' => 'webhook',
                'endpoint' => 'webhooks.doku',
                'payload' => $call->payload,
            ]);


            $call->external_ref = $payment->external_ref;
            $call->result = 'ok';
            $call->processed_at = now();
            $call->save();
        });

        if ($payment->status === PaymentStatus::PAID) {
            event(new PaymentPaid($payment->id, $payment->product_subscription_id));
            dispatch(new AssignMemberToGroup($payment->product_subscription_id));
        }


        return response()->json(['ok' => true]);
    }
}
