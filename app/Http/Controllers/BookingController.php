<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\BookingService;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StoreCheckBookingRequest;
use App\Models\ProductSubscription;
use App\Models\GroupParticipant;
use App\Models\ProductPackage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;


class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function booking(Product $product, Request $request)
    {
        // $tax = 0.11;
        // $totalTaxAmount = $tax * $product->price_per_person;
        // $grandTotalAmount = $product->price_per_person + $totalTaxAmount;
        $grandTotalAmount = $product->price_per_person;

        $package = null;
        if ($request->filled('package_id')) {
            $package = ProductPackage::where('product_id', $product->id)
                ->where('is_enabled', true)
                ->findOrFail($request->integer('package_id'));
        }

        return view('booking.booking', compact('product', 'totalTaxAmount', 'grandTotalAmount'));
    }

    public function bookingStore(Product $product, StoreBookingRequest $request)
    {
        $validated = $request->validate([
            'package_id' => [
                'required',
                'integer',
                Rule::exists('product_packages', 'id')->where('product_id', $product->id)->where('is_enabled', true)
            ],
        ]);

        $package = ProductPackage::findOrFail($validated['package_id']);

        $price = $package->type === 'patungan'
            ? (int) ($package->price_per_seat ?? 0)
            : (int) ($package->price_total ?? 0);

        $grandTotal = $price;

        $subscriptionId = DB::table('product_subscriptions')->insertGetId([
            'product_id'          => $product->id,
            'product_package_id'  => $package->id,
            'email'               => \Illuminate\Support\Facades\Auth::user()->email ?? $request->input('email'),
            'is_paid'             => false,
            'total_amount'        => $grandTotal,
            'total_tax_amount'    => 0,
            'duration'            => $package->duration_value,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        try {
            $this->bookingService->storeBookingInSession($product, $validated);
            $this->bookingService->placeToGroup($subscriptionId, $package);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to store booking. Please try again.']);
        }

        return redirect()->route('front.payment');
    }

    public function payment()
    {
        $data = $this->bookingService->payment();
        // dd($data);
        return view('booking.payment', $data);
    }

    public function paymentStore(StorePaymentRequest $request)
    {
        $validated = $request->validated();
        $bookingTransactionId = $this->bookingService->paymentStore($validated);

        if ($bookingTransactionId) {
            return redirect()->route('front.booking_finished', $bookingTransactionId);
        }

        return redirect()->route('front.index')->withErrors(['error' => 'Payment failed. Please try again.']);
    }

    public function bookingFinished(ProductSubscription $productSubscription)
    {
        return view('booking.booking_finished', compact('productSubscription'));
    }

    public function checkBooking()
    {
        return view('booking.check_booking');
    }

    public function checkBookingDetails(StoreCheckBookingRequest $request)
    {
        $validated = $request->validated();

        $bookingData = $this->bookingService->getBookingDetailsWithGroupAndCapacity($validated);
        // dd($bookingData);
        // echo "<script>console.log('Booking Details:', " . json_encode($bookingData) . ");</script>";

        if ($bookingData) {
            return view('booking.check_booking_details', $bookingData);
        }

        return redirect()->route('front.check_booking')->withErrors(['error' => 'Transaction not found']);
    }
}
