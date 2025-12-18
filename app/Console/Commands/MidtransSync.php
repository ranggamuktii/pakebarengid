<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ProductSubscription;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Log;

class MidtransSync extends Command
{
    protected $signature = 'midtrans:sync {--dry-run} {--limit=100}';
    protected $description = 'Sync Midtrans transaction statuses into product_subscriptions';

    public function handle(MidtransService $midtrans)
    {
        $dry = $this->option('dry-run');
        $limit = (int)$this->option('limit');

        $this->info('Starting Midtrans sync' . ($dry ? ' (dry-run)' : ''));

        $query = ProductSubscription::where('payment_gateway', 'like', '%midtrans%')
            ->where(function ($q) {
                $q->whereNull('gateway_transaction_id')
                    ->orWhere('gateway_transaction_id', '');
            })
            ->orWhere(function ($q) {
                $q->where('is_paid', false)
                    ->whereNotNull('gateway_transaction_id');
            })
            ->limit($limit);

        $subs = $query->get();

        $this->info('Found ' . $subs->count() . ' subscriptions to check');

        $report = ['updated' => 0, 'skipped' => 0, 'errors' => 0];

        foreach ($subs as $sub) {
            try {
                $this->info('Checking subscription id=' . $sub->id . ' order=' . ($sub->gateway_order_id ?? '-'));
                $orderId = $sub->gateway_order_id ?? $sub->gateway_transaction_id;
                if (!$orderId) {
                    $this->line(' - no order/tx id, skipping');
                    $report['skipped']++;
                    continue;
                }

                $status = $midtrans->getStatus($orderId);
                if (!$status) {
                    $this->line(' - no status from Midtrans, skipped');
                    $report['skipped']++;
                    continue;
                }

                if ($dry) {
                    $this->line(' - dry-run: would sync subscription ' . $sub->id);
                    $report['skipped']++;
                    continue;
                }

                $midtrans->syncFromStatus($sub, $status);
                $report['updated']++;
                $this->line(' - synced');
            } catch (\Throwable $e) {
                Log::error('Midtrans sync command failed', ['error' => $e->getMessage(), 'subscription_id' => $sub->id]);
                $report['errors']++;
                $this->line(' - error: ' . $e->getMessage());
            }
        }

        $this->info('Sync finished: ' . json_encode($report));
        return 0;
    }
}
