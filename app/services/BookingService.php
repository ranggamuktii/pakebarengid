<?php

namespace App\Services;

use App\Models\GroupParticipant;
use App\Models\Product;
use App\Models\ProductSubscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\SubscriptionGroup;

class BookingService
{

    public function getBookingDetails(array $validated)
    {
        return ProductSubscription::where('booking_trx_id', $validated['booking_trx_id'])
            ->where('phone', $validated['phone'])
            ->first();
    }
    protected function calculateBookingData(Product $product, $validatedData)
    {
        $ppn = 0.11;
        $price = $product->price_per_person;
        $totalPpn = $ppn * $price;
        $totalAmount = $price + $totalPpn;

        return [
            'product_id' => $product->id,
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'duration' => $product->duration,
            'price_per_person' => $price,
            'sub_total' => $price,
            'total_ppn' => $totalPpn,
            'total_amount' => $totalAmount,
        ];
    }

    public function storeBookingInSession($product, $validatedData)
    {
        $bookingData = $this->calculateBookingData($product, $validatedData);
        Session::put('booking_data', $bookingData);
    }

    public function payment()
    {
        $booking = session('booking_data', []);
        if (empty($booking)) {
            Log::error('No booking data found in session.');
            return [];
        }

        $product = Product::find($booking['product_id']);

        return compact('booking', 'product');
    }

    public function paymentStore(array $validated)
    {
        $bookingData = Session::get('booking_data');
        if (!$bookingData) {
            Log::error('No booking data found in session.');
            return null;
        }

        // closed-based transaction
        return DB::transaction(function () use ($validated, $bookingData) {
            if (isset($validated['proof'])) {
                $proofPath = $validated['proof']->store('proofs', 'public');
                $validated['proof'] = $proofPath; // proofs/buktitransfer.png
            }

            $validated = array_merge($validated, [
                'name' => $bookingData['name'],
                'email' => $bookingData['email'],
                'phone' => $bookingData['phone'],
                'duration' => $bookingData['duration'],
                'total_tax_amount' => $bookingData['total_ppn'],
                'price' => $bookingData['price_per_person'],
                'total_amount' => $bookingData['total_amount'],
                'product_id' => $bookingData['product_id'],
                'is_paid' => false,
            ]);

            $newBooking = ProductSubscription::create($validated);

            return $newBooking->id;
        });
    }

    public function getBookingDetailsWithGroupAndCapacity(array $validatedData)
    {
        $bookingDetails = ProductSubscription::with(['product'])
            ->where('booking_trx_id', $validatedData['booking_trx_id'])
            ->first();

        if (!$bookingDetails) {
            return null;
        }

        $group = GroupParticipant::where('booking_trx_id', $bookingDetails->booking_trx_id)->first();

        $subscriptionGroup = null;

        if ($group) {
            $subscriptionGroup = $group->subscriptionGroup()
                ->with(['groupParticipants', 'groupMessages'])
                ->first();
        }

        $productCapacity = $bookingDetails->product->capacity ?? 0;


        $totalparticipants = $subscriptionGroup->groupParticipants->count();
        $remainingSlots = $productCapacity - $totalparticipants;


        return [
            'bookingDetails' => $bookingDetails,
            'subscriptionGroup' => $subscriptionGroup,
            'productCapacity' => $productCapacity,
            'totalparticipants' => $totalparticipants,
            'remainingSlots' => $remainingSlots,
        ];
    }

    public function assignToGroupByProductSubscriptionId(int $productSubscriptionId): void
    {
        DB::transaction(function () use ($productSubscriptionId) {
            $ps = ProductSubscription::with('product')->findOrFail($productSubscriptionId);

            $capacity = (int) ($ps->product->capacity ?? 0);
            if ($capacity <= 0) {
                Log::warning('Capacity not set for product', ['product_id' => $ps->product_id]);
                return;
            }

            // Cari grup aktif produk yang belum penuh (lock untuk hindari race)
            $group = SubscriptionGroup::where('product_id', $ps->product_id)
                ->whereColumn('participant_count', '<', 'max_capacity')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            // Jika tidak ada, buat grup baru
            if (! $group) {
                $group = SubscriptionGroup::create([
                    'product_id' => $ps->product_id,
                    'product_subscription_id' => $ps->id,
                    'max_capacity' => $capacity,
                    'participant_count' => 0,
                ]);
            }

            // Tambah participant
            GroupParticipant::create([
                'subscription_group_id' => $group->id,
                'name' => $ps->name,
                'email' => $ps->email,
                'booking_trx_id' => $ps->booking_trx_id,
            ]);

            // Update counter
            $group->increment('participant_count');
        });
    }
}
