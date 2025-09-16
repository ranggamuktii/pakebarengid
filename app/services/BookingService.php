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

    protected function calculateBookingData(Product $product, array $validatedData): array
    {
        $ppn = 0.11;
        $price = $product->price_per_person;
        $totalPpn = $ppn * $price;
        $totalAmount = $price + $totalPpn;

        if (!empty($validatedData['package_detail_id'])) {
            $detail = ProductPackageDetail::with('package')
                ->where('is_active', true)
                ->findOrFail((int)$validatedData['package_detail_id']);

            $pkg    = $detail->package;
            $price  = (int)$detail->price; // TANPA PPN
            $durVal = (int)$detail->duration_value;

            return [
                'product_id'                 => $product->id,
                'product_package_id'         => $pkg->id,
                'product_package_detail_id'  => $detail->id,
                'name'                       => $validatedData['name'],
                'email'                      => $validatedData['email'],
                'phone'                      => $validatedData['phone'],
                'duration'                   => $durVal,
                'price_per_person'           => $price,
                'sub_total'                  => $price,
                'total_ppn'                  => 0,
                'total_amount'               => $price,
            ];
        }

        // Fallback: paket lama tanpa detail
        $pkg = ProductPackage::where('product_id', $product->id)
            ->where('is_enabled', true)
            ->findOrFail((int)($validatedData['fallback_package_id'] ?? 0));

        $price = $pkg->is_private ? (int)($pkg->price_total ?? 0) : (int)($pkg->price_per_seat ?? 0);

        return [
            'product_id'                 => $product->id,
            'product_package_id'         => $pkg->id,
            'product_package_detail_id'  => null,
            'name'                       => $validatedData['name'],
            'email'                      => $validatedData['email'],
            'phone'                      => $validatedData['phone'],
            'duration'                   => (int)($pkg->duration_value ?? 1),
            'price_per_person'           => $price,
            'sub_total'                  => $price,
            'total_ppn'                  => $totalPpn,
            'total_amount'               => $totalAmount,
        ];
    }

    public function storeBookingInSession(Product $product, array $validatedData): void
    {
        $bookingData = $this->calculateBookingData($product, $validatedData);
        Session::put('booking_data', $bookingData);
    }

    public function payment(): array
    {
        $booking = session('booking_data', []);
        if (empty($booking)) {
            Log::error('No booking data found in session.');
            return [];
        }

        $product = Product::find($booking['product_id']);
        $package = !empty($booking['product_package_id']) ? ProductPackage::find($booking['product_package_id']) : null;
        $detail  = !empty($booking['product_package_detail_id']) ? ProductPackageDetail::find($booking['product_package_detail_id']) : null;

        return compact('booking', 'product', 'package', 'detail');
    }

    public function paymentStore(array $validated): ?int
    {
        $bookingData = Session::get('booking_data');
        if (!$bookingData) {
            Log::error('No booking data found in session.');
            return null;
        }

        return DB::transaction(function () use ($validated, $bookingData) {
            // Upload proof (opsional)
            if (isset($validated['proof'])) {
                $proofPath = $validated['proof']->store('proofs', 'public');
                $validated['proof'] = $proofPath; // e.g. proofs/bukti.png
            }

            // Merge snapshot dari session (TANPA PPN)
            $payload = array_merge($validated, [
                'name'                => $bookingData['name'],
                'email'               => $bookingData['email'],
                'phone'               => $bookingData['phone'],

                'product_id'          => $bookingData['product_id'],
                'product_package_id'  => $bookingData['product_package_id'] ?? null,
                'product_package_detail_id'  => $bookingData['product_package_detail_id'] ?? null,

                'duration'            => $bookingData['duration'],
                'price'               => $bookingData['price_per_person'],
                'total_tax_amount'    => 0,
                'total_amount'        => $bookingData['total_amount'],

                'is_paid'             => false,
            ]);

            $newBooking = ProductSubscription::create($payload);

            // NOTE: Sesuai alur saat ini, penempatan ke grup dilakukan SETELAH verifikasi pembayaran.
            // Jika nanti ingin otomatis di sini, panggil:
            // $this->placeToGroupByPackage($newBooking->id, $payload['product_package_id']);

            return $newBooking->id;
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
            if ($pkg && $pkg->seats) {
                $productCapacity = (int) $pkg->seats;
            }
        }
        if ($productCapacity <= 0) {
            $productCapacity = (int) ($booking->product->capacity ?? 1);
        }

        $totalparticipants = $subscriptionGroup ? $subscriptionGroup->groupParticipants->count() : 0;
        $remainingSlots = max(0, $productCapacity - $totalparticipants);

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

        if ($package->is_private) {
            $group = SubscriptionGroup::create([
                'product_id'         => $sub->product_id,
                'product_package_id' => $package->id,
                'max_capacity'       => $package->seats ?? 1,
                'status'             => 'active',
            ]);
        } else {
            // kapasitas patungan ambil dari product.capacity
            $product = Product::find($sub->product_id);
            $cap     = max((int)($product->capacity ?? 2), 2);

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

            if ($package->type === 'private') {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $package->id,
                    'max_capacity'       => $package->seats ?? 1,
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
                        'max_capacity'       => $package->seats ?? 1,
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
