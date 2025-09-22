<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\BookingService;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StoreCheckBookingRequest;
use App\Models\ProductSubscription;
use App\Models\ProductPackageDetail;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function checkBookingAuto(Request $request)
    {
        // middleware 'signed' sudah memvalidasi tanda tangan URL (signature) :contentReference[oaicite:1]{index=1}
        $bookingTrxId = $request->query('booking_trx_id');

        if (!$bookingTrxId) {
            return redirect()->route('front.check_booking')
                ->withErrors(['error' => 'Invalid link.']);
        }

        $data = $this->bookingService->getBookingDetailsWithGroupAndCapacity([
            'booking_trx_id' => $bookingTrxId,
        ]);

        if ($data) {
            return view('booking.check_booking_details', $data);
        }

        return redirect()->route('front.check_booking')
            ->withErrors(['error' => 'Transaction not found']);
    }

    public function booking(Product $product, Request $request)
    {
        if (! \Illuminate\Support\Facades\Auth::check()) {
            session()->flash('toast', [
                'type'    => 'warning',
                'title'   => 'Login untuk pengalaman lebih baik',
                'message' => 'Anda belum login. Anda tetap bisa lanjut, namun progress & riwayat pesanan tidak akan tersimpan ke akun.',
            ]);
        }

        $basePrice         = (int) $product->price_per_person;
        $grandTotalAmount  = $basePrice;

        // (Baru) pilihan paket dari details (varian)
        $picked = null;
        if ($request->filled('package_detail_id')) {
            $detail = ProductPackageDetail::with('package')
                ->whereHas(
                    'package',
                    fn($q) => $q
                        ->where('product_id', $product->id)
                        ->where('is_enabled', true)
                )
                ->findOrFail((int) $request->integer('package_detail_id'));

            $picked = [
                'detail_id'      => $detail->id,
                'package_id'     => $detail->product_package_id,
                'package_name'   => $detail->package->name,
                'duration_value' => (int) $detail->duration_value,
                'duration_unit'  => $detail->duration_unit,
                'price'          => (int) $detail->price,                 // harga varian (per-orang / total sesuai paket)
                'seats'          => (int) ($detail->package->seats ?? 0), // utk tampilkan kapasitas bila sharing
                'is_sharing'     => $detail->package->name === 'Sharing Pakebareng',
            ];

            // override panel harga dengan harga varian
            $basePrice         = $picked['price'];
            $grandTotalAmount  = $basePrice;
        }

        // Prefill form (name/email/phone)
        $prefill = [
            'name'  => old('name', \Illuminate\Support\Facades\Auth::user()->name  ?? ''),
            'email' => old('email', \Illuminate\Support\Facades\Auth::user()->email ?? ''),
            'phone' => old('phone', ''),
        ];

        return view('booking.booking', compact(
            'product',
            'basePrice',
            'grandTotalAmount',
            'picked',
            'prefill'
        ));
    }

    public function bookingStore(Product $product, Request $request)
    {
        // Harus login
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('toast', [
                    'type' => 'warning',
                    'title' => 'Silakan login',
                    'message' => 'Anda harus login sebelum memesan.',
                ]);
        }

        // Validasi: detail paket harus milik product ini & aktif
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'package_detail_id' => [
                'required',
                'integer',
                Rule::exists('product_package_details', 'id')->where(function ($q) use ($product) {
                    $q->where('is_active', true)
                        ->whereIn('product_package_id', function ($sub) use ($product) {
                            $sub->select('id')
                                ->from('product_packages')
                                ->where('product_id', $product->id)
                                ->where('is_enabled', true);
                        });
                }),
            ],
            // 'coupon' => ['nullable','string','max:50'], // opsional kalau nanti dipakai
        ]);

        // Ambil detail + paket (sudah dipastikan valid oleh rule di atas)
        $detail = ProductPackageDetail::with('package')
            ->where('is_active', true)
            ->whereHas('package', fn($q) => $q->where('product_id', $product->id)->where('is_enabled', true))
            ->findOrFail((int) $validated['package_detail_id']);

        // Simpan snapshot booking ke session 
        $this->bookingService->storeBookingInSessionByDetail($product, $detail->id, [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            // 'coupon' => $request->string('coupon')->toString() ?: null, // kalau dipakai
        ]);

        // Lanjut ke halaman payment (subscription akan dibuat saat paymentStore)
        return redirect()->route('front.payment');
    }

    public function payment()
    {
        $data = $this->bookingService->payment();
        // dd($data);

        // jika kosong, arahkan balik ke halaman produk
        if (empty($data) || empty($data['booking'] ?? null)) {
            return redirect()->route('front.index')
                ->with('toast', ['type' => 'warning', 'title' => 'Pesanan tidak ditemukan', 'message' => 'Silakan pilih paket terlebih dahulu.']);
        }

        // $data berisi: booking, product, package, detail
        return view('booking.payment', $data);
    }

    public function paymentStore(StorePaymentRequest $request)
    {
        // Pastikan snapshot booking ada (hasil dari bookingStore)
        if (! session()->has('booking_data')) {
            return redirect()
                ->route('front.index')
                ->withErrors(['error' => 'Session booking tidak ditemukan. Silakan ulangi dari halaman produk.']);
        }

        // Simpan pembayaran + buat ProductSubscription di service
        $productSubscriptionId = $this->bookingService->paymentStore($request->validated());

        if ($productSubscriptionId) {
            // Bersihkan snapshot agar tidak dobel-submit
            session()->forget('booking_data');

            // Lanjut ke halaman selesai
            return redirect()->route('front.booking_finished', $productSubscriptionId);
        }

        dd($request);

        // Gagal simpan di service
        return back()->withErrors(['error' => 'Payment failed. Please try again.']);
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
