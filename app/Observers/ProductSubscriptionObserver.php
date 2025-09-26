<?php

namespace App\Observers;

use App\Models\ProductSubscription;
use App\Models\SubscriptionGroup;
use App\Models\GroupParticipant;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\ProductPackageDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProductSubscriptionObserver
{
    public function creating(ProductSubscription $subscription)
    {
        $subscription->booking_trx_id = $subscription->booking_trx_id ?? $this->generateUniqueTrxId();
    }

    private function generateUniqueTrxId(): string
    {
        $date = now()->format('Ymd');                   // 20250925
        $key  = "order_seq:{$date}";

        // Atomik: auto-increment per hari
        $seq = Cache::increment($key);
        // Kadaluarsa kunci (opsional) agar reset harian
        if ($seq === 1) {
            Cache::put($key, $seq, now()->addDays(2));
        }

        $seqStr = str_pad((string) $seq, 5, '0', STR_PAD_LEFT);  // 00001, 00002, ...
        $id = "PB-{$date}-{$seqStr}";

        // Safety extra check (should be unique)
        if (ProductSubscription::where('booking_trx_id', $id)->exists()) {
            // fallback random
            return $this->generateTrxRandom();
        }

        return $id;
    }

    private function generateTrxRandom(): string
    {
        $date = now()->format('Ymd');
        for ($i = 0; $i < 5; $i++) {
            $rand = strtoupper(Str::random(6));
            $id   = "PB-{$date}-{$rand}";
            if (!ProductSubscription::where('booking_trx_id', $id)->exists()) {
                return $id;
            }
        }
        // fallback paling aman: ULID
        return "PB-{$date}-" . strtoupper(Str::ulid());
    }

    /**
     * Handle the ProductSubscription "created" event.
     */
    public function created(ProductSubscription $productSubscription): void
    {
        //
    }

    /**
     * Handle the ProductSubscription "updated" event.
     */
    public function updated(ProductSubscription $sub)
    {
        if (!($sub->isDirty('is_paid') && $sub->is_paid)) {
            return;
        }

        DB::transaction(function () use ($sub) {
            $product = \App\Models\Product::find($sub->product_id);

            $package = null;
            if ($sub->product_package_id) {
                $package = \App\Models\ProductPackage::find($sub->product_package_id);
            } elseif ($sub->product_package_detail_id) {
                $det = \App\Models\ProductPackageDetail::with('package')->find($sub->product_package_detail_id);
                $package = $det?->package;
            }

            $nextSeq = (int) DB::table('subscription_groups')
                ->where('product_id', $sub->product_id)
                ->lockForUpdate()
                ->max('seq_no');

            $cap = $package?->seats ? (int)$package->seats
                : ($product?->capacity ? (int)$product->capacity : 1);
            $cap = max($cap, 1);

            $isPrivate = isset($package->is_private)
                ? (bool) $package->is_private
                : (($package->type ?? null) === 'private');

            // --- PRIVATE -> grup baru
            if ($isPrivate) {
                $payload = [
                    'product_id'               => $sub->product_id,
                    'product_subscription_id'  => $sub->id,
                    'product_package_id'       => $package?->id,
                    'max_capacity'             => $cap,
                    'participant_count'        => 0,
                    'seq_no'                   => $nextSeq + 1,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('subscription_groups', 'status')) {
                    $payload['status'] = 'active';
                }

                $group = \App\Models\SubscriptionGroup::create($payload);

                \App\Models\GroupParticipant::firstOrCreate(
                    ['subscription_group_id' => $group->id, 'email' => $sub->email],
                    ['name' => $sub->name ?? null, 'booking_trx_id' => $sub->booking_trx_id ?? null]
                );

                $group->increment('participant_count');
                return;
            }

            // --- PATUNGAN -> cari grup existing yg belum penuh
            $hasParticipant = \Illuminate\Support\Facades\Schema::hasColumn('subscription_groups', 'participant_count');

            $groupQuery = \App\Models\SubscriptionGroup::query()
                ->where('product_id', $sub->product_id)
                ->when($package?->id, fn($q) => $q->where('product_package_id', $package->id))
                ->orderBy('id')
                ->lockForUpdate();

            if ($hasParticipant) {
                $groupQuery->whereColumn('participant_count', '<', 'max_capacity');
            } else {
                // kalau gak ada kolom penanda terisi, paksa bikin group baru
                $groupQuery->whereRaw('1=0');
            }

            $group = $groupQuery->first();

            // Skema "baru": group terhubung via product_subscription_id (tanpa product_package_id)
            if (!$group && \Illuminate\Support\Facades\Schema::hasColumn('subscription_groups', 'product_subscription_id')) {
                $subq = \App\Models\SubscriptionGroup::query()
                    ->from('subscription_groups as sg')
                    ->join('product_subscriptions as ps', 'ps.id', '=', 'sg.product_subscription_id')
                    ->where('sg.product_id', $sub->product_id)
                    ->when($package?->id, fn($q) => $q->where('ps.product_package_id', $package->id))
                    ->orderBy('sg.id')
                    ->lockForUpdate()
                    ->select('sg.*');

                if ($hasParticipant) {
                    $subq->whereColumn('sg.participant_count', '<', 'sg.max_capacity');
                } else {
                    $subq->whereRaw('1=0');
                }

                $group = $subq->first();
            }

            if (!$group) {
                $payload = [
                    'product_id'               => $sub->product_id,
                    'product_subscription_id'  => $sub->id,
                    'product_package_id'       => $package?->id,
                    'max_capacity'             => $cap,
                    'participant_count'        => 0,
                    'seq_no'                   => $nextSeq + 1,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('subscription_groups', 'status')) {
                    $payload['status'] = 'active';
                }
                $group = \App\Models\SubscriptionGroup::create($payload);
            }

            \App\Models\GroupParticipant::firstOrCreate(
                ['subscription_group_id' => $group->id, 'email' => $sub->email],
                ['name' => $sub->name ?? null, 'booking_trx_id' => $sub->booking_trx_id ?? null]
            );

            if ($hasParticipant) {
                $group->increment('participant_count');
            }
        });
    }

    /**
     * Handle the ProductSubscription "deleted" event.
     */
    public function deleted(ProductSubscription $productSubscription): void
    {
        //
    }

    /**
     * Handle the ProductSubscription "restored" event.
     */
    public function restored(ProductSubscription $productSubscription): void
    {
        //
    }

    /**
     * Handle the ProductSubscription "force deleted" event.
     */
    public function forceDeleted(ProductSubscription $productSubscription): void
    {
        //
    }
}
