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
        // Trigger hanya saat status pembayaran berubah -> paid
        if (!($sub->isDirty('is_paid') && $sub->is_paid)) {
            return;
        }

        DB::transaction(function () use ($sub) {
            // ----- Resolve product & package -----
            $product = Product::find($sub->product_id);

            $package = null;
            if ($sub->product_package_id) {
                $package = ProductPackage::find($sub->product_package_id);
            } elseif ($sub->product_package_detail_id) {
                $det = ProductPackageDetail::with('package')->find($sub->product_package_detail_id);
                $package = $det?->package;
            }

            // Kapasitas (seats) fallback → product capacity
            $cap = $package?->seats ? (int) $package->seats
                : ($product?->capacity ? (int) $product->capacity : 1);
            $cap = max($cap, 1);

            // Deteksi private vs patungan
            $isPrivate = isset($package->is_private)
                ? (bool) $package->is_private
                : (($package->type ?? null) === 'private');

            // ----- PRIVATE: selalu grup baru -----
            if ($isPrivate) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $package?->id,
                    'max_capacity'       => $cap,
                    'status'             => 'active',
                ]);

                GroupParticipant::firstOrCreate(
                    ['subscription_group_id' => $group->id, 'email' => $sub->email],
                    ['name' => $sub->name ?? null, 'booking_trx_id' => $sub->booking_trx_id ?? null]
                );

                // Increment sesuai kolom yang ada
                try {
                    $group->increment('participant_count');
                } catch (\Throwable) {
                    try {
                        $group->increment('current_capacity');
                    } catch (\Throwable) {
                    }
                }

                return;
            }

            // ----- PATUNGAN: cari grup existing dengan paket yang sama & belum penuh -----

            // 1) Skema lama: group punya product_package_id langsung
            $group = SubscriptionGroup::query()
                ->where('product_id', $sub->product_id)
                ->when($package?->id, fn($q) => $q->where('product_package_id', $package->id))
                ->when(Schema::hasColumn('subscription_groups', 'status'), fn($q) => $q->where('status', 'active'))
                ->whereColumn(DB::raw('COALESCE(participant_count, current_capacity, 0)'), '<', 'max_capacity')
                ->orderBy('id')               // isi yang paling tua dulu
                ->lockForUpdate()
                ->first();

            // 2) Skema “baru”: group punya product_subscription_id → join ke subscriptions utk tahu package_id
            if (!$group && Schema::hasColumn('subscription_groups', 'product_subscription_id')) {
                $group = SubscriptionGroup::query()
                    ->from('subscription_groups as sg')
                    ->join('product_subscriptions as ps', 'ps.id', '=', 'sg.product_subscription_id')
                    ->where('sg.product_id', $sub->product_id)
                    ->when($package?->id, fn($q) => $q->where('ps.product_package_id', $package->id))
                    ->when(Schema::hasColumn('subscription_groups', 'status'), fn($q) => $q->where('sg.status', 'active'))
                    ->whereColumn(DB::raw('COALESCE(sg.participant_count, sg.current_capacity, 0)'), '<', 'sg.max_capacity')
                    ->orderBy('sg.id')
                    ->lockForUpdate()
                    ->select('sg.*')
                    ->first();
            }

            // 3) Jika tidak ada satupun → buat grup baru (skema lama)
            if (!$group) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $package?->id,
                    'max_capacity'       => $cap,
                    'status'             => 'active',
                ]);
            }

            // Tambah participant (hindari duplikat)
            GroupParticipant::firstOrCreate(
                ['subscription_group_id' => $group->id, 'email' => $sub->email],
                ['name' => $sub->name ?? null, 'booking_trx_id' => $sub->booking_trx_id ?? null]
            );

            // Update terisi
            try {
                $group->increment('participant_count');
            } catch (\Throwable) {
                try {
                    $group->increment('current_capacity');
                } catch (\Throwable) {
                }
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
