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
use App\Services\MidtransService;
use Illuminate\Support\Str;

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

        $basePrice      = (int) ($product->price_per_person ?? 0);
        $picked         = null;
        $seats          = 1;
        $perPerson      = $basePrice;
        $isSharing      = false;
        $originalPrice  = $perPerson;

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
                $discountAmount   = (int) $result->discountAmount;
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
                'price'          => (int) $detail->price,
                'seats'          => (int) ($detail->package->seats ?? 0),
                'is_sharing'     => $detail->package->name === 'Sharing Pakebareng',
            ];

            // override panel harga
            $basePrice        = (int) $picked['price'];
            $perPerson        = $basePrice;
            $seats            = (int) ($picked['seats'] ?: 1);
            $isSharing        = (bool) $picked['is_sharing'];
            $originalPrice    = $isSharing ? ($perPerson * max(1, $seats)) : $perPerson;
            $grandTotalAmount = $basePrice;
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

    public function bookingStore(Product $product, Request $request, MidtransService $mid)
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

        // Snapshot booking (service sudah hitung per-seat utk sharing)
        $this->bookingService->storeBookingInSessionByDetail($product, $detail->id, [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'phone'  => $validated['phone'],
            'coupon' => $validated['coupon'] ?? null,
        ]);

        // ===== Kupon (basis per-seat untuk sharing) =====
        if (!empty($validated['coupon'])) {
            $coupon = \App\Models\Coupon::where('code', trim($validated['coupon']))->first();

            $seats       = (int) ($detail->package->seats ?? 1);
            $isPrivate   = (bool) ($detail->package->is_private ?? false);
            $packageType = $isPrivate ? 'private' : 'sharing';

            $rawPrice = (int) $detail->price; // total
            $perSeat  = $isPrivate ? $rawPrice : (int) floor($rawPrice / max(1, $seats));

            if ($coupon) {
                $check = $coupon->validateFor(
                    productId: (int) $product->id,
                    subtotal: (int) $perSeat,           // ← DISKON PER-SEAT
                    packageType: $packageType,
                    customerEmail: (string) $validated['email']
                );

                if (!empty($check['ok'])) {
                    $perSeatDiscount = (int)($check['discount'] ?? 0);
                    $perSeatTotal    = (int)($check['total']    ?? ($perSeat - $perSeatDiscount));

                    $discountAmount = $isPrivate ? $perSeatDiscount : ($perSeatDiscount * max(1, $seats));
                    $grandTotal     = $isPrivate ? $perSeatTotal    : ($perSeatTotal    * max(1, $seats));

                    // simpan ke session agar tidak dihitung ulang di layer lain
                    $booking = session('booking_data', []);
                    $booking['coupon_id']       = $coupon->id;
                    $booking['coupon_code']     = $coupon->code;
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

        // === Buat ProductSubscription PENDING, lalu redirect ke Midtrans Snap ===
        $booking = session('booking_data', []);
        if (!$booking) {
            return back()->withErrors(['error' => 'Session booking tidak ditemukan. Silakan ulangi dari halaman produk.']);
        }

        $durationForDb = (int)(
            $booking['duration_value']
            ?? (is_numeric($booking['duration'] ?? null)
                ? $booking['duration']
                : (int) preg_replace('/\D+/', '', (string)($booking['duration'] ?? 0))
            )
        );

        $perSeat   = (int)($booking['price_per_person'] ?? $booking['price'] ?? 0);
        $seats     = (int)($booking['seats'] ?? (int)($detail->package->seats ?? 1));
        $isPrivate = (bool)($detail->package->is_private ?? false);

        $finalTotal = isset($booking['total_amount'])
            ? (int)$booking['total_amount']
            : ($isPrivate ? $perSeat : $perSeat * max(1, $seats));

        // Unik order_id untuk Midtrans
        $orderId = 'PB-' . now()->timezone('Asia/Jakarta')->format('YmdHis') . '-' . $product->id . '-' . Str::upper(Str::random(4));

        // Simpan subscription pending
        $sub = \App\Models\ProductSubscription::create([
            'user_id'                    => Auth::id(),
            'name'                       => $booking['name'],
            'email'                      => $booking['email'],
            'phone'                      => $booking['phone'],
            'product_id'                 => $booking['product_id'],
            'product_package_id'         => $booking['product_package_id'] ?? null,
            'product_package_detail_id'  => $booking['product_package_detail_id'] ?? null,
            'duration'                   => $durationForDb,
            'price'                      => $perSeat,           // per-seat (sharing) / total (private)
            'total_amount'               => $finalTotal,        // total akhir (setelah kupon)
            'customer_bank_name'         => null,
            'customer_bank_number'       => null,
            'customer_bank_account'      => null,
            'payment_method'             => $validated['payment_method'],
            'payment_gateway'            => 'midtrans',
            'booking_trx_id'             => now()->format('ymdHis') . '-' . $product->id,
            'is_paid'                    => false,
            'gateway_order_id'           => $orderId,
        ]);

        try {
            // Buat Snap token & redirect URL
            [$token, $redirectUrl] = $mid->createSnapForSubscription($sub, $validated['payment_method']);

            $sub->update([
                'snap_token'        => $token,
                'snap_redirect_url' => $redirectUrl,
            ]);

            // Bersihkan snapshot agar tidak double-submit
            session()->forget('booking_data');

            // Redirect ke Hosted Payment Page Midtrans
            return redirect()->away($redirectUrl);
        } catch (\Throwable $e) {
            Log::error('Create Midtrans transaction failed', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);

            // Opsional: hapus subscription yg pending jika Snap gagal
            try {
                $sub->delete();
            } catch (\Throwable $ignored) {
            }

            return back()->withErrors(['error' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.']);
        }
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

        $bookingTrxId = $productSubscription->booking_trx_id
            ?? $productSubscription->trx_id
            ?? null;

        $phone = $productSubscription->phone
            ?? (Auth::user()->phone ?? null);

        // Signed URL GET → /check-booking/auto (berlaku 30 hari)
        $autoUrl = $bookingTrxId
            ? URL::temporarySignedRoute('front.check_booking_auto', now()->addDays(30), [
                'booking_trx_id' => $bookingTrxId,
            ])
            : null;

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
