<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\MidtransWebhookLog;
use App\Models\ProductSubscription;

class ProcessMidtransNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $logId, public array $payload)
    {
        // noop
    }

    public function handle()
    {
        try {
            $log = MidtransWebhookLog::find($this->logId);

            // Ensure payload is an array
            $payload = $this->payload;
            $orderId = (string)($payload['order_id'] ?? '');

            // Find subscription
            $sub = ProductSubscription::where('gateway_order_id', $orderId)
                ->orWhere('gateway_transaction_id', $payload['transaction_id'] ?? null)
                ->first();

            if (! $sub) {
                if ($log) {
                    $log->update(['result' => 'error', 'error_message' => 'Subscription not found']);
                }
                Log::warning('ProcessMidtransNotification: subscription not found', ['order_id' => $orderId]);
                return;
            }

            // Resolve service and booking service lazily
            $midtrans = app(\App\Services\MidtransService::class);
            $bookingService = app(\App\Services\BookingService::class);

            // Prefer to re-query status from Midtrans for canonical state (short timeout + retries inside service)
            try {
                $status = $midtrans->getStatus($orderId);
            } catch (\Throwable $e) {
                // If external call fails, fallback to using webhook payload
                Log::warning('Midtrans status fetch failed, using payload fallback', ['error' => $e->getMessage(), 'order_id' => $orderId]);
                $status = (object) $payload;
            }

            // Sync DB snapshot (idempotent)
            $midtrans->syncFromStatus($sub, $status);

            $txStatus = (string)($status->transaction_status ?? $payload['transaction_status'] ?? '');
            if (in_array($txStatus, ['settlement', 'capture', 'success'], true) && ! $sub->is_paid) {
                // Finalize payment (idempotent)
                $bookingService->finalizePaidSubscription($sub, [
                    'gateway_payment_type' => $payload['payment_type'] ?? ($status->payment_type ?? null),
                ]);
            }

            if ($log) {
                $log->update(['result' => 'success']);
            }
        } catch (\Throwable $e) {
            Log::error('ProcessMidtransNotification failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString(), 'logId' => $this->logId]);
            if (!empty($log) && $log instanceof MidtransWebhookLog) {
                $log->update(['result' => 'error', 'error_message' => $e->getMessage()]);
            }

            // Let the job be retried according to queue settings
            throw $e;
        }
    }
}
