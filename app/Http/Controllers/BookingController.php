<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\BookingService;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StoreCheckBookingRequest;
use App\Models\ProductPackage;
use App\Models\ProductSubscription;
use App\Models\ProductPackageDetail;
use App\Models\GroupParticipant;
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
        // JANGAN UBAH TAX/GRAND TOTAL (frontend masih bergantung)
        $tax = 0.11;
        $totalTaxAmount    = $tax * $product->price_per_person;
        $grandTotalAmount  = $product->price_per_person + $totalTaxAmount;
        $grandTotalAmount  = $product->price_per_person;

        // (Baru) tangkap package_detail_id untuk prefill tampilan
        $selectedDetail = null;
        if ($request->filled('package_detail_id')) {
            $selectedDetail = ProductPackageDetail::with('package')
                ->whereHas('package', fn($q) => $q->where('product_id', $product->id))
                ->findOrFail((int) $request->get('package_detail_id'));
        }

        return view('booking.booking', compact('product', 'totalTaxAmount', 'grandTotalAmount', 'selectedDetail'));
    }

    public function bookingStore(Product $product, Request $request)
    {
        // Validasi minimal (tetap dukung skema baru: package_detail_id)
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'package_detail_id' => [
                'required',
                'integer',
                Rule::exists('product_package_details', 'id')->where(function ($q) use ($product) {
                    $q->whereIn('product_package_id', function ($sub) use ($product) {
                        $sub->select('id')->from('product_packages')->where('product_id', $product->id);
                    });
                }),
            ],
        ]);

        // Ambil detail + paket (harga & kapasitas diambil dari sini)
        $detail  = ProductPackageDetail::with('package')->findOrFail($validated['package_detail_id']);
        $package = $detail->package;

        // Harga langsung dari detail (baik patungan/private)
        $price      = (int) $detail->price;
        $grandTotal = $price; // tanpa PPN (ikuti alur sekarang)

        // Simpan subscription (pakai DB::table agar minimal perubahan)
        $subscriptionId = DB::table('product_subscriptions')->insertGetId([
            'product_id'                 => $product->id,
            'product_package_id'         => $package->id,
            'product_package_detail_id'  => $detail->id,
            'email'                      => \Illuminate\Support\Facades\Auth::user()->email ?? $validated['email'],
            'is_paid'                    => false,
            'total_amount'               => $grandTotal,
            'total_tax_amount'           => 0,
            'duration'                   => $detail->duration_value, // simpan value (unit bisa disimpan terpisah bila ada kolom)
            'created_at'                 => now(),
            'updated_at'                 => now(),
        ]);

        try {
            // Simpan sesi booking berdasar DETAIL (untuk halaman payment)
            $this->bookingService->storeBookingInSessionByDetail($product, $detail->id, [
                'name'  => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ]);

            // Auto-place ke grup sesuai paket (private/patungan)
            $this->bookingService->placeToGroup($subscriptionId, $package);
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Failed to store booking. Please try again.']);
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
