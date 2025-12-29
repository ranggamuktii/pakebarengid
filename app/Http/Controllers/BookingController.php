<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\BookingService;
use App\Http\Requests\StoreCheckBookingRequest;
use App\Models\ProductSubscription;
use App\Models\ProductPackageDetail;
use Illuminate\Validation\Rule;
use App\Services\CouponService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\MidtransService;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    protected $bookingService;
    private const ACCESS_SESSION_KEY = 'booking_access';
    private const RESUME_SESSION_KEY = 'booking_resume_subscription_id';
    private const BOOKING_WINDOW_MINUTES = 15;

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

        // Ambil subscription dari database
        $subscription = ProductSubscription::where('booking_trx_id', $bookingTrxId)->first();

        if (!$subscription) {
            return redirect()->route('front.check_booking')
                ->withErrors(['error' => 'Transaction not found']);
        }

        // BUG-001 FIX: Jika status masih unpaid, verifikasi ke payment gateway
        if (!$subscription->is_paid && ($subscription->gateway_order_id || $subscription->gateway_transaction_id)) {
            try {
                $midtransService = app(MidtransService::class);
                $lookupId = $subscription->gateway_order_id ?: $subscription->gateway_transaction_id;
                $status = $midtransService->getStatus((string) $lookupId);

                // Sync status dari gateway
                $midtransService->syncFromStatus($subscription, $status);

                $txStatus = (string)($status->transaction_status ?? ($status->status ?? ''));

                // Jika ternyata sudah paid, finalisasi pembayaran
                if ($midtransService->isPaid($txStatus)) {
                    $bookingService = app(BookingService::class);
                    $bookingService->finalizePaidSubscription($subscription, [
                        'gateway_payment_type' => (string)($status->payment_type ?? ''),
                    ]);

                    // Refresh data subscription setelah finalisasi
                    $subscription->refresh();
                }
            } catch (\Exception $e) {
                Log::warning('Failed to verify payment status in checkBookingAuto', [
                    'booking_trx_id' => $bookingTrxId,
                    'error' => $e->getMessage()
                ]);
            }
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

    public function prepare(Product $product, Request $request)
    {
        if (! Auth::check()) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan login untuk melanjutkan pemesanan.',
            ], 401);
        }

        $validated = $request->validate([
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
        ]);

        $detail = ProductPackageDetail::with('package')->findOrFail((int) $validated['package_detail_id']);

        $now = Carbon::now();
        $token = (string) Str::uuid();
        $expiresAt = $now->copy()->addMinutes(self::BOOKING_WINDOW_MINUTES);

        session([self::ACCESS_SESSION_KEY => [
            'token' => $token,
            'product_id' => $product->id,
            'package_detail_id' => $detail->id,
            'issued_at' => $now->timestamp,
            'expires_at' => $expiresAt->timestamp,
        ]]);

        $pending = ProductSubscription::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('is_paid', false)
            ->latest('id')
            ->first();

        if ($pending) {
            session([self::RESUME_SESSION_KEY => $pending->id]);
        } else {
            session()->forget(self::RESUME_SESSION_KEY);
        }

        return response()->json([
            'ok' => true,
            'redirect' => route('front.booking', ['product' => $product->slug, 'token' => $token]),
            'expires_at' => $expiresAt->timestamp,
        ]);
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

        $token = (string) $request->query('token', '');
        $access = session(self::ACCESS_SESSION_KEY, []);

        if (!$token || !hash_equals((string) ($access['token'] ?? ''), $token) || ($access['product_id'] ?? null) !== $product->id) {
            return redirect()->route('front.details', $product->slug)
                ->withErrors(['error' => 'Sesi pemesanan tidak valid. Silakan mulai dari halaman detail produk.']);
        }

        $expiresAtTs = $access['expires_at'] ?? null;
        $expiresAt = $expiresAtTs ? Carbon::createFromTimestamp($expiresAtTs) : null;
        if (! $expiresAt || now()->greaterThanOrEqualTo($expiresAt)) {
            session()->forget(self::ACCESS_SESSION_KEY);
            return redirect()->route('front.details', $product->slug)
                ->withErrors(['error' => 'Sesi pemesanan sudah berakhir. Silakan pilih paket kembali.']);
        }

        $bookingWindowSeconds = max(0, now()->diffInSeconds($expiresAt, false));
        $detailId = $access['package_detail_id'] ?? null;

        $ignorePending = $request->boolean('ignore_pending');
        if ($ignorePending) {
            session()->forget(self::RESUME_SESSION_KEY);
        }

        $resumeSubscription = null;
        $resumeId = session(self::RESUME_SESSION_KEY);
        if ($resumeId) {
            $resumeCandidate = ProductSubscription::where('id', $resumeId)
                ->where('user_id', Auth::id())
                ->first();

            if (! $resumeCandidate) {
                session()->forget(self::RESUME_SESSION_KEY);
            } elseif ($resumeCandidate->product_id === $product->id && $resumeCandidate->is_paid) {
                session()->forget(self::ACCESS_SESSION_KEY);
                session()->forget(self::RESUME_SESSION_KEY);

                return redirect()->route('front.booking_finished', $resumeCandidate)
                    ->with('toast', [
                        'type' => 'success',
                        'title' => 'Pesanan sudah dibayar',
                        'message' => 'Kami arahkan ke detail pesanan kamu.',
                    ]);
            } elseif ($resumeCandidate->product_id === $product->id) {
                $resumeSubscription = $resumeCandidate;
            }
        }

        // 1) Default tanpa varian
        $basePrice        = (int) ($product->price_per_person ?? 0);
        $picked           = null;
        $seats            = 1;
        $isSharing        = false;
        $perPerson        = $basePrice;   // per-seat (sharing) / total (private) untuk tampilan
        $grandTotalAmount = $perPerson;   // nilai yang ditampilkan (per-seat utk sharing)

        $couponApplied    = null;
        $couponError      = null;
        $discountAmount   = 0;

        if ($detailId) {
            $detail = ProductPackageDetail::with('package')
                ->whereHas('package', fn($q) => $q
                    ->where('product_id', $product->id)
                    ->where('is_enabled', true))
                ->findOrFail((int) $detailId);

            $isSharing = ! (bool) ($detail->package->is_private ?? false);
            $seats     = (int) ($detail->package->seats ?: 1);

            $picked = [
                'detail_id'      => $detail->id,
                'package_id'     => $detail->product_package_id,
                'package_name'   => $detail->package->name,
                'duration_value' => (int) $detail->duration_value,
                'duration_unit'  => $detail->duration_unit,
                'price'          => (int) $detail->price,
                'seats'          => $seats,
                'is_sharing'     => $isSharing,
            ];

            $basePrice        = (int) $picked['price'];
            $perPerson        = $basePrice;
            $grandTotalAmount = $perPerson;
        }

        $couponCode = trim((string) old('coupon', ''));
        if ($couponCode !== '') {
            try {
                $result = $couponService->validateAndCompute($couponCode, (int) $product->id, (int) $perPerson);
                $discountAmount   = (int) $result->discountAmount;
                $couponApplied    = $result->coupon;
                $grandTotalAmount = max(0, ((int) $perPerson) - $discountAmount);
            } catch (\Throwable $e) {
                $couponError = $e->getMessage();
            }
        }

        $prefill = [
            'name'   => old('name', Auth::user()->name  ?? ''),
            'email'  => old('email', Auth::user()->email ?? ''),
            'phone'  => old('phone', ''),
            'coupon' => $couponCode,
        ];

        $showResumePrompt = false;
        $resumePaymentUrl = null;
        $startNewUrl = null;
        if (! $ignorePending && $resumeSubscription) {
            $expired = empty($resumeSubscription->qris_expires_at)
                || $resumeSubscription->qris_expires_at->isPast();

            if ($expired) {
                session()->forget(self::RESUME_SESSION_KEY);
                $resumeSubscription = null;
            } else {
                $showResumePrompt = true;
                $resumePaymentUrl = route('front.booking.payment', $resumeSubscription);
                $startNewUrl = route('front.booking', [
                    'product' => $product->slug,
                    'token' => $token,
                    'ignore_pending' => 1,
                ]);
            }
        } else {
            $resumeSubscription = null;
        }

        return view('booking.booking', [
            'product'               => $product,
            'basePrice'             => $basePrice,
            'grandTotalAmount'      => $grandTotalAmount,
            'picked'                => $picked,
            'prefill'               => $prefill,
            'discountAmount'        => $discountAmount,
            'couponApplied'         => $couponApplied,
            'couponError'           => $couponError,
            'bookingWindowSeconds'  => $bookingWindowSeconds,
            'bookingAccessToken'    => $token,
            'showResumePrompt'      => $showResumePrompt,
            'resumeSubscription'    => $resumeSubscription,
            'resumePaymentUrl'      => $resumePaymentUrl,
            'startNewBookingUrl'    => $startNewUrl,
        ]);
    }

    public function bookingStore(Product $product, Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('front.index')
                ->with('toast', [
                    'type' => 'warning',
                    'title' => 'Silakan login',
                    'message' => 'Silakan login dengan Google untuk melanjutkan.',
                ]);
        }

        $access = session(self::ACCESS_SESSION_KEY, []);
        $expiresAtTs = $access['expires_at'] ?? null;
        $expiresAt = $expiresAtTs ? Carbon::createFromTimestamp($expiresAtTs) : null;
        $sessionValid = ($access['product_id'] ?? null) === $product->id && $expiresAt && now()->lessThan($expiresAt);

        if (! $sessionValid) {
            $message = 'Sesi pemesanan Anda telah berakhir. Silakan kembali ke halaman produk dan mulai ulang.';
            if ($request->ajax() || $request->boolean('ajax_request')) {
                return response()->json([
                    'ok' => false,
                    'message' => $message,
                ], 419);
            }

            return redirect()->route('front.details', $product->slug)->withErrors(['error' => $message]);
        }

        if (! empty($access['package_detail_id'])) {
            $request->merge(['package_detail_id' => $access['package_detail_id']]);
        }

        // EXPIRE & DELETE semua QRIS lama yang belum dibayar untuk user ini dan produk ini
        \App\Models\ProductSubscription::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('is_paid', false)
            ->whereNotNull('qris_url')
            ->delete(); // DELETE langsung untuk keamanan & avoid konflik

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
            'coupon' => ['nullable', 'string', 'max:50'],
            'applied_coupon_code' => ['nullable', 'string', 'max:50'], // untuk persistence dari frontend
        ]);

        // Prioritaskan applied_coupon_code jika ada (dari coupon yang sudah di-apply)
        $couponCode = trim($validated['applied_coupon_code'] ?? $validated['coupon'] ?? '');
        if ($couponCode) {
            $validated['coupon'] = $couponCode;
        }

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

            $rawPrice = (int) $detail->price; // total
            $perSeat  = $isPrivate ? $rawPrice : (int) floor($rawPrice / max(1, $seats));

            if ($coupon) {
                $check = $coupon->validateFor(
                    productId: (int) $product->id,
                    subtotal: (int) $perSeat,           // ← DISKON PER-SEAT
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
            'payment_method'             => 'snap',
            'payment_gateway'            => 'midtrans-snap',
            // booking_trx_id akan di-generate otomatis oleh Observer
            'is_paid'                    => false,
            'gateway_order_id'           => $orderId,

            'coupon_id'                   => $booking['coupon_id']        ?? null,
            'coupon_code'                 => $booking['coupon_code']      ?? null,
            'discount_amount'             => $booking['discount_amount']  ?? 0,
        ]);

        try {
            $midtrans = app(MidtransService::class);
            $midtrans->createSnapTransaction($sub);

            session([self::RESUME_SESSION_KEY => $sub->id]);

            // Hapus snapshot booking dari session agar tidak dibuat ulang
            session()->forget('booking_data');

            // Siapkan data ringkas untuk respon JSON / view
            $basePrice        = (int) ($product->price_per_person ?? 0);
            $picked           = null;
            $seats            = 1;
            $isSharing        = false;
            $perPerson        = $basePrice;
            $grandTotalAmount = $perPerson;

            if (!empty($booking['product_package_detail_id'])) {
                $detailReload = ProductPackageDetail::with('package')
                    ->find($booking['product_package_detail_id']);

                if ($detailReload && $detailReload->package && $detailReload->package->product_id === $product->id) {
                    $isSharing = ! (bool) ($detailReload->package->is_private ?? false);
                    $seats     = (int) ($detailReload->package->seats ?: 1);

                    $picked = [
                        'detail_id'      => $detailReload->id,
                        'package_id'     => $detailReload->product_package_id,
                        'package_name'   => $detailReload->package->name,
                        'duration_value' => (int) $detailReload->duration_value,
                        'duration_unit'  => $detailReload->duration_unit,
                        'price'          => (int) $detailReload->price,
                        'seats'          => $seats,
                        'is_sharing'     => $isSharing,
                    ];

                    $basePrice        = (int) $picked['price'];
                    $perPerson        = $basePrice;
                    $grandTotalAmount = $perPerson;
                }
            }

            $couponApplied  = null;
            $couponError    = null;
            $discountAmount = (int) ($booking['discount_amount'] ?? 0);
            if (!empty($booking['coupon_id']) && $discountAmount > 0) {
                $couponApplied = \App\Models\Coupon::find($booking['coupon_id']);
            }

            $prefill = [
                'name'   => $sub->name,
                'email'  => $sub->email,
                'phone'  => $sub->phone,
                'coupon' => $booking['coupon_code'] ?? null,
            ];

            // Jika ini request AJAX untuk regenerate QR, kembalikan JSON saja
            if ($request->ajax() || $request->boolean('ajax_request')) {
                return response()->json([
                    'ok'             => true,
                    'subscription'   => [
                        'id'              => $sub->id,
                        'snap_token'      => $sub->snap_token,
                        'snap_redirect_url' => $sub->snap_redirect_url,
                        'booking_trx_id'  => $sub->booking_trx_id,
                        'status_url'      => (function () use ($sub) {
                            try {
                                return route('midtrans.status', $sub);
                            } catch (\Throwable $e) {
                                return url('/midtrans/status/' . ($sub->id ?? ''));
                            }
                        })(),
                        'is_paid'         => (bool) $sub->is_paid,
                        'expires_at'      => optional($sub->qris_expires_at)->timezone('UTC')->timestamp,
                    ],
                    'pricing'        => [
                        'unit_price'      => $perPerson,
                        'discount_amount' => $discountAmount,
                        'total'           => $finalTotal,
                    ],
                    'coupon'         => [
                        'code' => $couponApplied?->code,
                    ],
                ]);
            }

            // Default: kembali ke halaman booking dengan subscription (tanpa tombol Bayar Sekarang)
            return view('booking.booking', [
                'product'           => $product,
                'basePrice'         => $basePrice,
                'grandTotalAmount'  => $grandTotalAmount,
                'picked'            => $picked,
                'prefill'           => $prefill,
                'discountAmount'    => $discountAmount,
                'couponApplied'     => $couponApplied,
                'couponError'       => $couponError,
                'subscription'      => $sub,
                'bookingWindowSeconds' => ($sub->qris_expires_at && $sub->qris_expires_at->greaterThan(now()))
                    ? $sub->qris_expires_at->diffInSeconds(now())
                    : 0,
                'bookingAccessToken'   => null,
                'showResumePrompt'     => false,
                'resumeSubscription'   => null,
                'resumePaymentUrl'     => null,
                'startNewBookingUrl'   => null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Create Midtrans transaction failed', [
                'order_id' => $orderId,
                'midtrans' => [
                    'merchant_id'   => config('services.midtrans.merchant_id'),
                    'is_production' => (bool) config('services.midtrans.is_production', true),
                    'qris_acquirer' => (string) config('services.midtrans.qris_acquirer', ''),
                ],
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            // Opsional: hapus subscription yg pending jika gagal
            try {
                if (isset($sub) && $sub) {
                    $sub->delete();
                }
            } catch (\Throwable $ignored) {
            }

            // Jika ini permintaan AJAX, kembalikan JSON yang terstruktur
            if ($request->ajax() || $request->boolean('ajax_request')) {
                $rawMessage = (string) $e->getMessage();
                $providerMessage = null;

                // Midtrans SDK sering menyisipkan JSON response dalam pesan exception:
                // "... API response: {...}"
                if (preg_match('/API response:\s*(\{.*\})/s', $rawMessage, $m)) {
                    $decoded = json_decode($m[1], true);
                    if (is_array($decoded)) {
                        $providerMessage = (string) ($decoded['status_message'] ?? ($decoded['message'] ?? ''));
                        $providerMessage = $providerMessage !== '' ? $providerMessage : null;
                    }
                }

                // Pesan yang aman untuk user
                $userMessage = 'Gagal membuat transaksi pembayaran. Silakan coba lagi.';
                if ($providerMessage) {
                    // Prefer provider message jika ada (lebih informatif untuk case aktivasi channel)
                    $userMessage = $providerMessage;
                }

                return response()->json([
                    'ok' => false,
                    'message' => $userMessage,
                    'provider_message' => $providerMessage,
                    'debug' => config('app.debug') ? $e->getMessage() : null,
                ], 200);
            }

            return back()->withErrors(['error' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.']);
        }
    }


    public function payment(ProductSubscription $productSubscription)
    {
        $this->authorize('view', $productSubscription);

        if ($productSubscription->is_paid) {
            return redirect()->route('front.booking_finished', $productSubscription);
        }

        $productSubscription->loadMissing(['product', 'packageDetail.package']);

        // Ensure Snap token is available for resume payment
        if (empty($productSubscription->snap_token)) {
            try {
                $midtrans = app(MidtransService::class);
                $midtrans->createSnapTransaction($productSubscription);
                $productSubscription->refresh();
            } catch (\Throwable $e) {
                Log::warning('Failed to create Snap token for resume payment', [
                    'subscription_id' => $productSubscription->id,
                    'error' => $e->getMessage(),
                ]);

                return redirect()->route('front.details', $productSubscription->product?->slug)
                    ->withErrors(['error' => 'Transaksi pembayaran belum siap. Silakan coba lagi.']);
            }
        }

        // Return the main booking view with the subscription data so the QR and status UI
        // are rendered in the existing checkout page. This removes the separate
        // payment blade which is no longer used.
        $product = $productSubscription->product;
        $basePrice = (int) ($product->price_per_person ?? 0);

        $prefill = [
            'name'  => $productSubscription->name,
            'email' => $productSubscription->email,
            'phone' => $productSubscription->phone,
            'coupon' => $productSubscription->coupon_code ?? null,
        ];

        $discountAmount = (int) ($productSubscription->discount_amount ?? 0);

        $resumeSeconds = 0;
        if ($productSubscription->qris_expires_at && $productSubscription->qris_expires_at->greaterThan(now())) {
            $resumeSeconds = $productSubscription->qris_expires_at->diffInSeconds(now());
        }

        return view('booking.booking', [
            'product' => $product,
            'basePrice' => $basePrice,
            'grandTotalAmount' => $productSubscription->total_amount ?? $basePrice,
            'picked' => null,
            'prefill' => $prefill,
            'discountAmount' => $discountAmount,
            'couponApplied' => null,
            'couponError' => null,
            'subscription' => $productSubscription,
            'bookingWindowSeconds' => $resumeSeconds,
            'bookingAccessToken' => null,
            'showResumePrompt' => false,
            'resumeSubscription' => null,
            'resumePaymentUrl' => null,
            'startNewBookingUrl' => null,
        ]);
    }

    public function bookingFinished(ProductSubscription $productSubscription)
    {
        $this->authorize('view', $productSubscription);

        session()->forget(self::ACCESS_SESSION_KEY);
        session()->forget(self::RESUME_SESSION_KEY);

        // BUG-001 & BUG-002 FIX: Verifikasi status pembayaran ke gateway jika masih unpaid
        if (!$productSubscription->is_paid && ($productSubscription->gateway_order_id || $productSubscription->gateway_transaction_id)) {
            try {
                $midtransService = app(MidtransService::class);
                $lookupId = $productSubscription->gateway_order_id ?: $productSubscription->gateway_transaction_id;
                $status = $midtransService->getStatus((string) $lookupId);

                // Sync status dari gateway
                $midtransService->syncFromStatus($productSubscription, $status);

                $txStatus = (string)($status->transaction_status ?? ($status->status ?? ''));

                // Jika ternyata sudah paid, finalisasi pembayaran
                if ($midtransService->isPaid($txStatus)) {
                    $this->bookingService->finalizePaidSubscription($productSubscription, [
                        'gateway_payment_type' => (string)($status->payment_type ?? ''),
                    ]);

                    // Refresh data subscription setelah finalisasi
                    $productSubscription->refresh();
                }
            } catch (\Exception $e) {
                Log::warning('Failed to verify payment status in bookingFinished', [
                    'subscription_id' => $productSubscription->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $productSubscription->loadMissing([
            'product',
            'package',
            'packageDetail.package',
            // Group/Sharing dimatikan: jangan load relasi grup lagi
        ]);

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

        // BUG-002 FIX: Flash message hanya muncul jika benar-benar sudah paid
        // Dan hanya untuk fresh payment (bukan dari cek manual)
        if ($productSubscription->is_paid && !session()->has('toast')) {
            session()->flash('toast', [
                'type' => 'success',
                'title' => 'Pembayaran Berhasil',
                'message' => 'Transaksi Anda telah dikonfirmasi. Terima kasih!'
            ]);
        }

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
        $bookingDetails = \App\Models\ProductSubscription::where('booking_trx_id', $validated['booking_trx_id'])
            ->when(!empty($validated['phone']), function ($q) use ($validated) {
                $q->where('phone', $validated['phone']);
            })
            ->first();

        if (! $bookingDetails) {
            return redirect()->route('front.check_booking')->withErrors(['error' => 'Transaction not found']);
        }

        // BUG-001 FIX: Verifikasi status pembayaran ke gateway jika masih unpaid
        if (!$bookingDetails->is_paid && $bookingDetails->gateway_transaction_id) {
            // Cek apakah QRIS sudah expired
            $qrisExpired = $bookingDetails->qris_expires_at && now()->isAfter($bookingDetails->qris_expires_at);

            if (!$qrisExpired) {
                try {
                    $midtransService = app(MidtransService::class);
                    $statusTargetId = $bookingDetails->gateway_order_id ?: $bookingDetails->gateway_transaction_id;
                    $status = $midtransService->getStatus((string) $statusTargetId);

                    // Sync status dari gateway
                    $midtransService->syncFromStatus($bookingDetails, $status);

                    $gatewayStatus = (string)($status->transaction_status ?? ($status->status ?? ''));

                    // Jika ternyata sudah paid, finalisasi pembayaran
                    if ($midtransService->isPaid($gatewayStatus)) {
                        $this->bookingService->finalizePaidSubscription($bookingDetails, [
                            'gateway_payment_type' => 'qris',
                        ]);

                        // Refresh data subscription setelah finalisasi
                        $bookingDetails->refresh();

                        // Flash message sukses HANYA jika benar-benar paid
                        session()->flash('toast', [
                            'type' => 'success',
                            'title' => 'Pembayaran Berhasil',
                            'message' => 'Transaksi Anda telah dikonfirmasi. Terima kasih!'
                        ]);
                    }
                    // Jika expired/cancelled dari gateway, tandai sebagai cancelled
                    elseif (in_array($midtransService->mapStatusToTransactionStatus($gatewayStatus), ['expire', 'cancel'], true)) {
                        $bookingDetails->update(['status' => 'cancelled']);
                        $bookingDetails->refresh();

                        session()->flash('toast', [
                            'type' => 'warning',
                            'title' => 'Transaksi Expired',
                            'message' => 'Waktu pembayaran telah habis. Silakan buat pesanan baru.'
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to verify payment status in checkBookingDetails', [
                        'booking_trx_id' => $validated['booking_trx_id'],
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                // QRIS expired, update status jika belum
                if ($bookingDetails->status !== 'cancelled') {
                    $bookingDetails->update(['status' => 'cancelled']);
                    $bookingDetails->refresh();
                }

                session()->flash('toast', [
                    'type' => 'warning',
                    'title' => 'QRIS Expired',
                    'message' => 'Waktu pembayaran telah habis. Silakan buat pesanan baru.'
                ]);
            }
        }

        // Load data yang diperlukan untuk view check_booking_details
        $data = $this->bookingService->getBookingDetailsWithGroupAndCapacity([
            'booking_trx_id' => $bookingDetails->booking_trx_id,
        ]);

        if (!$data) {
            return redirect()->route('front.check_booking')->withErrors(['error' => 'Unable to load booking details']);
        }

        // Return view langsung, BUKAN redirect ke booking_finished
        return view('booking.check_booking_details', $data);
    }

    /**
     * API endpoint untuk polling payment status (real-time check)
     * Digunakan di check_booking_details untuk auto-refresh status
     */
    public function checkPaymentStatusApi(Request $request)
    {
        $validated = $request->validate([
            'booking_trx_id' => 'required|string',
            'phone' => 'required|string',
        ]);

        // Get booking details
        $bookingDetails = \App\Models\ProductSubscription::where('booking_trx_id', $validated['booking_trx_id'])
            ->where('phone', $validated['phone'])
            ->first();

        if (!$bookingDetails) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        // Check payment status via Mayar if not paid yet
        if (!$bookingDetails->is_paid && $bookingDetails->gateway_transaction_id) {
            try {
                $mayarService = app(\App\Services\MidtransService::class);
                $status = $mayarService->getStatus($bookingDetails->gateway_transaction_id);
                $mayarService->syncFromStatus($bookingDetails, $status);

                $mayarStatus = (string)($status->status ?? '');

                // Finalize if payment settled
                if ($mayarService->isPaid($mayarStatus)) {
                    $bookingService = app(\App\Services\BookingService::class);
                    $bookingService->finalizePaidSubscription($bookingDetails, [
                        'gateway_payment_type' => 'qris',
                    ]);

                    // Refresh to get updated data
                    $bookingDetails->refresh();
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to check payment in API polling', [
                    'booking_trx_id' => $validated['booking_trx_id'],
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Return JSON response with updated status
        return response()->json([
            'success' => true,
            'is_paid' => $bookingDetails->is_paid,
            'qris_expired' => $bookingDetails->qris_expires_at && $bookingDetails->qris_expires_at->isPast(),
            'status_message' => $bookingDetails->is_paid ? 'Pembayaran berhasil' : 'Menunggu pembayaran',
        ]);
    }
}
