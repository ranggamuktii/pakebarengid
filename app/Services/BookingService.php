<?php

namespace App\Services;

use App\Models\GroupParticipant;
use App\Models\Product;
use App\Models\ProductSubscription;
use App\Models\ProductPackage;
use App\Models\ProductPackageDetail;
use App\Models\SubscriptionGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class BookingService
{
    public function getBookingDetails(array $validated)
    {
        return ProductSubscription::where('booking_trx_id', $validated['booking_trx_id'])
            ->where('phone', $validated['phone'])
            ->first();
    }

    /**
     * LEGACY PATH (pakai field product lama atau fallback package_id)
     * Catatan: PPN/total_amount TIDAK diubah untuk menjaga kompatibilitas frontend lama.
     */
    protected function calculateBookingData(Product $product, array $validatedData): array
    {
        // Perhitungan lama (dipertahankan)
        $ppn        = 0.11;
        $price      = $product->price_per_person;
        $totalPpn   = $ppn * $price;
        $totalAmount = $price + $totalPpn;

        // Jika user memilih DETAIL paket (skema baru), pakai path baru
        if (!empty($validatedData['package_detail_id'])) {
            $detail = ProductPackageDetail::with('package')
                ->where('is_active', true)
                ->findOrFail((int) $validatedData['package_detail_id']);

            $pkg    = $detail->package;
            $price  = (int) $detail->price; // TANPA PPN (sesuai implementasi baru)
            $durVal = (int) $detail->duration_value;
            $durUnit = (string) $detail->duration_unit;

            return [
                'product_id'                 => $product->id,
                'product_package_id'         => $pkg->id,
                'product_package_detail_id'  => $detail->id,

                'name'                       => $validatedData['name'],
                'email'                      => $validatedData['email'],
                'phone'                      => $validatedData['phone'],

                // untuk kompat pembayaran & tampilan
                'duration_value'             => $durVal,
                'duration_unit'              => $durUnit,
                'duration'                   => $durVal . ' ' . $durUnit,

                'price'                      => $price,           // nilai generik
                'price_per_person'           => $price,           // agar paymentStore tetap aman
                'sub_total'                  => $price,
                'total_ppn'                  => 0,                // detail path: tanpa PPN (sesuai Anda)
                'total_amount'               => $price,
            ];
        }

        // Fallback: pilih package_id (skema lama)
        $pkg = ProductPackage::where('product_id', $product->id)
            ->where('is_enabled', true)
            ->findOrFail((int) ($validatedData['fallback_package_id'] ?? 0));

        $price = $pkg->is_private ? (int) ($pkg->price_total ?? 0) : (int) ($pkg->price_per_seat ?? 0);

        return [
            'product_id'                 => $product->id,
            'product_package_id'         => $pkg->id,
            'product_package_detail_id'  => null,

            'name'                       => $validatedData['name'],
            'email'                      => $validatedData['email'],
            'phone'                      => $validatedData['phone'],

            // kompat lama
            'duration'                   => (int) ($pkg->duration_value ?? 1),
            'price_per_person'           => $price,
            'sub_total'                  => $price,

            // PPN & total lama — JANGAN DIGANGGU
            'total_ppn'                  => $totalPpn,
            'total_amount'               => $totalAmount,
        ];
    }

    public function storeBookingInSession(Product $product, array $validatedData): void
    {
        $bookingData = $this->calculateBookingData($product, $validatedData);
        Session::put('booking_data', $bookingData);
    }

    /**
     * PATH BARU: simpan booking berdasarkan ProductPackageDetail
     * Tambahkan field yang dibutuhkan payment & UI agar konsisten.
     */
    public function storeBookingInSessionByDetail(Product $product, int $detailId, array $customer): void
    {
        $detail = ProductPackageDetail::with('package')
            ->whereHas('package', fn($q) => $q->where('product_id', $product->id))
            ->findOrFail($detailId);

        $durVal  = (int) $detail->duration_value;
        $durUnit = (string) $detail->duration_unit;
        $price   = (int) $detail->price;

        $booking = [
            'product_id'                 => $product->id,
            'product_name'               => $product->name,

            'product_package_id'         => $detail->product_package_id,
            'product_package_detail_id'  => $detail->id,
            'package_name'               => $detail->package->name,
            'seats'                      => (int) ($detail->package->seats ?? 1),

            'duration_value'             => $durVal,
            'duration_unit'              => $durUnit,
            'duration'                   => $durVal . ' ' . $durUnit, // untuk kompat paymentStore

            'price'                      => $price,      // generik
            'price_per_person'           => $price,      // agar paymentStore selalu punya nilai

            // data customer
            'name'                       => $customer['name'],
            'email'                      => $customer['email'],
            'phone'                      => $customer['phone'],

            // total tanpa PPN (sesuai implementasi baru)
            'sub_total'                  => $price,
            'total_ppn'                  => 0,
            'total_amount'               => $price,
        ];

        Session::put('booking_data', $booking);
    }

    public function payment(): array
    {
        $booking = session('booking_data', []);
        if (empty($booking)) {
            Log::error('No booking data found in session.');
            return [];
        }

        $product = Product::find($booking['product_id']);
        $package = !empty($booking['product_package_id'])
            ? ProductPackage::find($booking['product_package_id'])
            : null;
        $detail  = !empty($booking['product_package_detail_id'])
            ? ProductPackageDetail::find($booking['product_package_detail_id'])
            : null;

        return compact('booking', 'product', 'package', 'detail');
    }

    public function paymentStore(array $validated): ?int
    {
        $booking = Session::get('booking_data');
        if (!$booking) {
            Log::error('No booking data found in session.');
            return null;
        }

        return DB::transaction(function () use ($validated, $booking) {
            // Upload bukti (opsional)
            if (isset($validated['proof'])) {
                $validated['proof'] = $validated['proof']->store('proofs', 'public');
            }

            // Normalisasi nilai agar aman untuk kedua path (legacy / detail)
            $priceForDb   = $booking['price_per_person'] ?? $booking['price'] ?? 0;
            $durationForDb = $booking['duration']
                ?? (isset($booking['duration_value'], $booking['duration_unit'])
                    ? ($booking['duration_value'] . ' ' . $booking['duration_unit'])
                    : null);

            $payload = array_merge($validated, [
                'name'                        => $booking['name'],
                'email'                       => $booking['email'],
                'phone'                       => $booking['phone'],

                'product_id'                  => $booking['product_id'],
                'product_package_id'          => $booking['product_package_id'] ?? null,
                'product_package_detail_id'   => $booking['product_package_detail_id'] ?? null,

                'duration'                    => $durationForDb, // kompat lama
                'price'                       => $priceForDb,    // kompat lama (field 'price' di subscriptions)
                'total_tax_amount'            => $booking['total_ppn'] ?? 0, // JANGAN ubah
                'total_amount'                => $booking['total_amount'],

                'is_paid'                     => false,
            ]);

            $sub = ProductSubscription::create($payload);

            // Catatan: penempatan ke grup masih setelah verifikasi pembayaran (sesuai catatan Anda).
            // Jika ingin otomatis: $this->placeToGroupByPackage($sub->id, $payload['product_package_id']);

            return $sub->id;
        });
    }

    public function getBookingDetailsWithGroupAndCapacity(array $validatedData): ?array
    {
        $booking = ProductSubscription::with(['product'])
            ->where('booking_trx_id', $validatedData['booking_trx_id'])
            ->first();

        if (!$booking) return null;

        $participant = GroupParticipant::where('booking_trx_id', $booking->booking_trx_id)->first();
        $subscriptionGroup = null;

        if ($participant) {
            $subscriptionGroup = $participant->subscriptionGroup()
                ->with(['groupParticipants', 'groupMessages'])
                ->first();
        }

        $productCapacity = 0;
        if ($subscriptionGroup && $subscriptionGroup->product_package_id) {
            $pkg = ProductPackage::find($subscriptionGroup->product_package_id);
            if ($pkg && $pkg->seats) $productCapacity = (int) $pkg->seats;
        }
        if ($productCapacity <= 0) {
            $productCapacity = (int) ($booking->product->capacity ?? 1);
        }

        $totalparticipants = $subscriptionGroup ? $subscriptionGroup->groupParticipants->count() : 0;
        $remainingSlots    = max(0, $productCapacity - $totalparticipants);

        return [
            'bookingDetails'     => $booking,
            'subscriptionGroup'  => $subscriptionGroup,
            'productCapacity'    => $productCapacity,
            'totalparticipants'  => $totalparticipants,
            'remainingSlots'     => $remainingSlots,
        ];
    }

    public function placeToGroup(int $subscriptionId, ProductPackage $package): void
    {
        $sub = ProductSubscription::findOrFail($subscriptionId);
        $cap = max((int) ($package->seats ?? 1), 1);

        if (!empty($package->is_private)) {
            // Private: selalu grup baru
            $group = SubscriptionGroup::create([
                'product_id'         => $sub->product_id,
                'product_package_id' => $package->id,
                'max_capacity'       => $cap,
                'status'             => 'active',
            ]);
        } else {
            // Patungan: cari grup yang belum penuh
            $group = SubscriptionGroup::where('product_id', $sub->product_id)
                ->where('product_package_id', $package->id)
                ->whereColumn('current_capacity', '<', 'max_capacity')
                ->lockForUpdate()
                ->first();

            if (!$group) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $package->id,
                    'max_capacity'       => $cap,
                    'status'             => 'active',
                ]);
            }
        }

        GroupParticipant::firstOrCreate([
            'subscription_group_id'   => $group->id,
            'product_subscription_id' => $sub->id,
            'email'                   => $sub->email,
        ]);

        $group->increment('current_capacity');
    }

    public function placeToGroupByPackage(int $productSubscriptionId, int $productPackageId): SubscriptionGroup
    {
        return DB::transaction(function () use ($productSubscriptionId, $productPackageId) {
            $sub = ProductSubscription::findOrFail($productSubscriptionId);

            $package = ProductPackage::where('id', $productPackageId)
                ->where('product_id', $sub->product_id)
                ->where('is_enabled', true)
                ->firstOrFail();

            // Gunakan is_private (tetap kompatibel bila field 'type' ada)
            $isPrivate = isset($package->is_private)
                ? (bool) $package->is_private
                : ($package->type ?? null) === 'private';

            $cap = max((int) ($package->seats ?? 1), 1);

            if ($isPrivate) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $package->id,
                    'max_capacity'       => $cap,
                    'status'             => 'active',
                ]);
            } else {
                $group = SubscriptionGroup::where('product_id', $sub->product_id)
                    ->where('product_package_id', $package->id)
                    ->whereColumn('current_capacity', '<', 'max_capacity')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$group) {
                    $group = SubscriptionGroup::create([
                        'product_id'         => $sub->product_id,
                        'product_package_id' => $package->id,
                        'max_capacity'       => $cap,
                        'status'             => 'active',
                    ]);
                }
            }

            GroupParticipant::firstOrCreate([
                'subscription_group_id'   => $group->id,
                'product_subscription_id' => $sub->id,
                'email'                   => $sub->email,
            ]);

            $group->increment('current_capacity');

            return $group;
        });
    }
}
