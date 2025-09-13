<?php


namespace App\Contracts;


use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Http\Request;


interface PaymentProvider
{
    /** Create invoice/order at PSP and return ['external_ref'=>..., 'redirect_url'=>..., 'expired_at'=>CarbonInterface] */
    public function createInvoice(Payment $payment): array;


    /** Verify webhook signature */
    public function verifyWebhook(Request $request): bool;


    /** Parse webhook payload to structured data: ['external_ref'=>..., 'status'=>PaymentStatus::*, 'paid_at'=>?Carbon] */
    public function parseWebhook(Request $request): array;


    /** Optional: query payment status on-demand */
    public function fetchStatus(Payment $payment): PaymentStatus;
}
