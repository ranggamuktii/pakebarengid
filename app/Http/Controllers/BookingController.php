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
use App\Services\CouponService;
use Illuminate\Support\Facades\Log;
use App\Models\CouponUsage;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
    protected $bookingService;

    use AuthorizesRequests;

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

    public function booking(Product $product, Request $request, CouponService $couponService)
    {
        if (! Auth::check()) {
            session()->flash('toast', [
                'type'    => 'warning',
                'title'   => 'Login untuk pengalaman lebih baik',
                'message' => 'Anda belum login. Anda tetap bisa lanjut, namun progress & riwayat pesanan tidak akan tersimpan ke akun.',
            ]);
        }

        $seats        = (int)($picked['seats'] ?? 1);
        $perPerson    = (int)($picked['price'] ?? $basePrice ?? 0);
        $isSharing    = (bool)($picked['is_sharing'] ?? false);
        $originalPrice = $isSharing ? ($perPerson * max($seats, 1)) : $perPerson;

        $basePrice         = (int) $product->price_per_person;
        $grandTotalAmount  = $basePrice;

        $couponApplied = null;
        $couponError   = null;
        $discountAmount = 0;

        $couponCode = trim((string) $request->query('coupon', ''));
        if ($couponCode !== '') {
            $subtotal    = (int) $originalPrice;
            $packageType = $isSharing ? 'sharing' : 'private';
            try {
                $result = $couponService->validateAndCompute($couponCode, (int)$product->id, $subtotal, $packageType);
                $discountAmount   = $result->discountAmount;
                $couponApplied    = $result->coupon;
                $grandTotalAmount = max(0, $subtotal - $discountAmount);
            } catch (\Throwable $e) {
                $couponError = $e->getMessage();
            }
        }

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
            'name'  => old('name', Auth::user()->name  ?? ''),
            'email' => old('email', Auth::user()->email ?? ''),
            'phone' => old('phone', ''),
        ];

        return view('booking.booking', compact(
            'product',
            'basePrice',
            'grandTotalAmount',
            'picked',
            'prefill',
            'discountAmount',
            'couponApplied',
            'couponError'
        ));
    }

    public function bookingStore(Product $product, Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('toast', [
                    'type' => 'warning',
                    'title' => 'Silakan login',
                    'message' => 'Anda harus login sebelum memesan.',
                ]);
        }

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
                            $sub->select('id')->from('product_packages')
                                ->where('product_id', $product->id)
                                ->where('is_enabled', true);
                        });
                }),
            ],
            'payment_method' => ['required', 'string', 'max:50'],
            'coupon' => ['nullable', 'string', 'max:50'],
        ]);

        $detail = ProductPackageDetail::with('package')
            ->where('is_active', true)
            ->whereHas('package', fn($q) => $q->where('product_id', $product->id)->where('is_enabled', true))
            ->findOrFail((int) $validated['package_detail_id']);

        // simpan snapshot (bagian service sudah membagi ke per-seat untuk sharing)
        $this->bookingService->storeBookingInSessionByDetail($product, $detail->id, [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'phone'  => $validated['phone'],
            'coupon' => $validated['coupon'] ?? null,
        ]);

        // ===== Kupon (basis per-seat untuk sharing) =====
        $couponApplied  = null;
        $discountAmount = 0;
        $grandTotal     = null;

        if (!empty($validated['coupon'])) {
            $coupon = \App\Models\Coupon::where('code', trim($validated['coupon']))->first();

            $seats      = (int) ($detail->package->seats ?? 1);
            $isPrivate  = (bool) ($detail->package->is_private ?? false);
            $packageType = $isPrivate ? 'private' : 'sharing';

            $rawPrice  = (int) $detail->price;                           // total
            $perSeat   = $isPrivate ? $rawPrice : (int) floor($rawPrice / max(1, $seats)); // ← basis kupon

            if ($coupon) {
                $check = $coupon->validateFor(
                    productId: (int) $product->id,
                    subtotal: (int) $perSeat,           // ← DISKON DIKENAKAN PER-SEAT
                    packageType: $packageType,
                    customerEmail: (string) $validated['email']
                );

                if (!empty($check['ok'])) {
                    $perSeatDiscount = (int)($check['discount'] ?? 0);
                    $perSeatTotal    = (int)($check['total']    ?? ($perSeat - $perSeatDiscount));

                    if ($isPrivate) {
                        $discountAmount = $perSeatDiscount;
                        $grandTotal     = $perSeatTotal;
                    } else {
                        $discountAmount = $perSeatDiscount * max(1, $seats);
                        $grandTotal     = $perSeatTotal    * max(1, $seats);
                    }

                    $couponApplied = $coupon;

                    // update session agar service tidak menghitung ulang
                    $booking = session('booking_data', []);
                    $booking['coupon_id']       = $couponApplied->id;
                    $booking['coupon_code']     = $couponApplied->code;
                    $booking['discount_amount'] = $discountAmount;
                    $booking['total_amount']    = $grandTotal;
                    session(['booking_data' => $booking]);
                } else {
                    session()->flash('toast', [
                        'type'    => 'warning',
                        'title'   => 'Kupon tidak dapat digunakan',
                        'message' => $check['message'] ?? 'Kupon tidak valid.',
                    ]);
                }
            } else {
                session()->flash('toast', [
                    'type'    => 'warning',
                    'title'   => 'Kupon tidak ditemukan',
                    'message' => 'Kode kupon tidak dikenali.',
                ]);
            }
        }

        // lanjutkan proses pembayaran
        $orderId = now()->format('ymdHis') . '-' . $product->id;
        $payload = [
            'payment_method'    => $validated['payment_method'],
            'payment_reference' => 'SP-' . $orderId,
            'notes'             => 'Single-page checkout',
        ];

        $productSubscriptionId = $this->bookingService->paymentStore($payload);

        if ($productSubscriptionId) {


            session()->forget('booking_data');
            return redirect()->route('front.booking_finished', $productSubscriptionId);
        }

        return back()->withErrors(['error' => 'Payment/creation failed. Please try again.']);
    }

    public function payment()
    {
        $data = $this->bookingService->payment();

        // jika kosong, arahkan balik ke halaman produk
        if (empty($data) || empty($data['booking'] ?? null)) {
            return redirect()->route('front.index')
                ->with('toast', ['type' => 'warning', 'title' => 'Pesanan tidak ditemukan', 'message' => 'Silakan pilih paket terlebih dahulu.']);
        }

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

        // Gagal simpan di service
        return back()->withErrors(['error' => 'Payment failed. Please try again.']);
    }

    public function bookingFinished(ProductSubscription $productSubscription)
    {
        $this->authorize('view', $productSubscription);

        $bookingTrxId = $productSubscription->booking_trx_id ?? $productSubscription->trx_id ?? null;
        $phone        = $productSubscription->phone ?? (Auth::user()->phone ?? null);

        // Signed URL GET → /check-booking/auto (route ini sudah pakai middleware 'signed')
        $autoUrl = $bookingTrxId
            ? URL::signedRoute('front.check_booking_auto', ['booking_trx_id' => $bookingTrxId])
            : null;

        // ⬇️ INI YANG WAJIB: kirim variabelnya ke view
        return view('booking.booking_finished', compact(
            'productSubscription',
            'bookingTrxId',
            'phone',
            'autoUrl'
        ));
    }


    public function checkBooking()
    {
        return view('booking.check_booking');
    }

    public function checkBookingDetails(StoreCheckBookingRequest $request)
    {
        $validated = $request->validated();

        $bookingData = $this->bookingService->getBookingDetailsWithGroupAndCapacity($validated);

        if ($bookingData) {
            return view('booking.check_booking_details', $bookingData);
        }

        return redirect()->route('front.check_booking')->withErrors(['error' => 'Transaction not found']);
    }
}
