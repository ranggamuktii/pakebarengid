<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductSubscription;
use App\Models\ProductPackage;
use App\Models\ProductPackageDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Whatsapp;

class BookingService
{
    public function getBookingDetails(array $validated)
    {
        return ProductSubscription::where('booking_trx_id', $validated['booking_trx_id'])
            ->where('phone', $validated['phone'])
            ->first();
    }

    /**
     * Get booking details with group and capacity information.
     * Since group/sharing feature is disabled, this returns basic booking info.
     *
     * @param array $validated Must contain 'booking_trx_id' and optionally 'phone'
     * @return array|null
     */
    public function getBookingDetailsWithGroupAndCapacity(array $validated): ?array
    {
        $query = ProductSubscription::with(['product', 'package', 'packageDetail.package'])
            ->where('booking_trx_id', $validated['booking_trx_id']);

        // If phone is provided, also filter by phone
        if (!empty($validated['phone'])) {
            $query->where('phone', $validated['phone']);
        }

        $bookingDetails = $query->first();

        if (!$bookingDetails) {
            return null;
        }

        $product = $bookingDetails->product;
        $packageDetail = $bookingDetails->packageDetail;
        $package = $bookingDetails->package ?? $packageDetail?->package;

        // Calculate capacity
        $productCapacity = $package?->seats ?? $product?->capacity ?? 1;

        // Group/Sharing feature disabled: treat all as private/non-sharing
        $isSharing = false;
        $remainingSlots = 0;
        $participants = collect();

        // Calculate prices
        $perPerson = (int)($bookingDetails->total_amount ?? $bookingDetails->price ?? 0);
        $originalPrice = (int)($bookingDetails->price ?? 0);

        $createdAtStr = $bookingDetails->created_at
            ? $bookingDetails->created_at->translatedFormat('d F Y, H:i')
            : '-';

        return [
            'bookingDetails'   => $bookingDetails,
            'product'          => $product,
            'packageDetail'    => $packageDetail,
            'productCapacity'  => $productCapacity,
            'remainingSlots'   => $remainingSlots,
            'participants'     => $participants,
            'isSharing'        => $isSharing,
            'perPerson'        => $perPerson,
            'originalPrice'    => $originalPrice,
            'createdAtStr'     => $createdAtStr,
        ];
    }

    protected function calculateBookingData(Product $product, array $validatedData): array
    {

        $price      = $product->price_per_person;
        $totalAmount = $price;

        // Jika user memilih DETAIL paket (skema baru), pakai path baru
        if (!empty($validatedData['package_detail_id'])) {
            $detail = ProductPackageDetail::with('package')
                ->where('is_active', true)
                ->findOrFail((int) $validatedData['package_detail_id']);

            $pkg    = $detail->package;
            $price  = (int) $detail->price;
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

        $durVal   = (int) $detail->duration_value;
        $durUnit  = (string) $detail->duration_unit;

        $seats      = (int) ($detail->package->seats ?? 1);
        $isPrivate  = (bool) ($detail->package->is_private ?? false);
        $rawPrice   = (int) $detail->price;
        $perSeat    = $isPrivate ? $rawPrice : (int) floor($rawPrice / max(1, $seats));

        $booking = [
            'product_id'                 => $product->id,
            'product_name'               => $product->name,

            'product_package_id'         => $detail->product_package_id,
            'product_package_detail_id'  => $detail->id,
            'package_name'               => $detail->package->name,
            'seats'                      => $seats,

            'duration_value'             => $durVal,
            'duration_unit'              => $durUnit,
            'duration'                   => $durVal . ' ' . $durUnit,

            'price'                      => $perSeat,
            'price_per_person'           => $perSeat,

            'name'                       => $customer['name'],
            'email'                      => $customer['email'],
            'phone'                      => $customer['phone'],

            'sub_total'                  => $isPrivate ? $perSeat : ($perSeat * $seats),
            'total_amount'               => $isPrivate ? $perSeat : ($perSeat * $seats),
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

    // Fitur grup/sharing dimatikan: tidak lagi menempatkan booking ke group.
    protected function autoPlaceToGroup(\App\Models\ProductSubscription $sub): void
    {
        // no-op
    }


    public function paymentStore(array $validated): ?int
    {
        $booking = Session::get('booking_data');
        if (!$booking) {
            Log::error('No booking data found in session.');
            return null;
        }

        $subId = DB::transaction(function () use ($validated, $booking) {
            // ==== Entity utama ====
            /** @var \App\Models\Product $product */
            $product = \App\Models\Product::findOrFail($booking['product_id']);

            /** @var \App\Models\ProductPackage|null $package */
            $package = !empty($booking['product_package_id'])
                ? \App\Models\ProductPackage::find($booking['product_package_id'])
                : null;

            if (!$package && !empty($booking['product_package_detail_id'])) {
                $det     = \App\Models\ProductPackageDetail::with('package')->find($booking['product_package_detail_id']);
                $package = $det?->package;
            }

            // ==== Normalisasi payment method → nama bank ====
            $paymentMethod = strtolower($validated['payment_method'] ?? '');
            $aliases = [
                'ewallet_gopay'     => 'ew_gopay',
                'ewallet_ovo'       => 'ew_ovo',
                'ewallet_dana'      => 'ew_dana',
                'ewallet_shopeepay' => 'ew_shopeepay',
                'ewallet_linkaja'   => 'ew_linkaja',
                'ewallet_sakuku'    => 'ew_sakuku',
                'indomaret'         => 'mm_indomaret',
                'alfamart'          => 'mm_alfamart',
            ];
            $normalizedMethod = $aliases[$paymentMethod] ?? $paymentMethod;

            $bankMap = [
                'qris'           => 'QRIS',
                'va_bca'         => 'BCA',
                'va_bri'         => 'BRI',
                'va_bni'         => 'BNI',
                'va_mandiri'     => 'Mandiri',
                'va_cimb'        => 'CIMB Niaga',
                'va_permata'     => 'Permata',
                'va_maybank'     => 'Maybank',
                'va_megasyariah' => 'Bank Mega/Syariah',
                'va_btn'         => 'BTN',
                'va_danamon'     => 'Danamon',
                'ew_gopay'       => 'GoPay',
                'ew_ovo'         => 'OVO',
                'ew_dana'        => 'DANA',
                'ew_shopeepay'   => 'ShopeePay',
                'ew_linkaja'     => 'LinkAja',
                'ew_sakuku'      => 'Sakuku',
                'mm_indomaret'   => 'Indomaret',
                'mm_alfamart'    => 'Alfamart',
            ];

            // ==== Simpan subscription ====
            /** @var \App\Models\ProductSubscription $sub */
            $sub = \App\Models\ProductSubscription::create([
                'user_id'                   => \Illuminate\Support\Facades\Auth::id(),
                'name'                      => $booking['name'],
                'email'                     => $booking['email'],
                'phone'                     => $booking['phone'],
                'product_id'                => $booking['product_id'],
                'product_package_id'        => $booking['product_package_id'] ?? null,
                'product_package_detail_id' => $booking['product_package_detail_id'] ?? null,
                'duration'                  => $booking['duration_value']
                    ?? (is_numeric($booking['duration'] ?? null)
                        ? $booking['duration']
                        : preg_replace('/\D+/', '', (string)($booking['duration'] ?? 0))
                    ),
                'price'                     => (int)($booking['price_per_person'] ?? $booking['price'] ?? 0),
                'total_amount'              => 0, // akan diisi setelah hitung kupon
                'customer_bank_name'        => $validated['customer_bank_name']
                    ?? ($normalizedMethod ? ($bankMap[$normalizedMethod] ?? strtoupper($normalizedMethod)) : 'N/A'),
                'customer_bank_account'     => (string)($validated['customer_bank_account'] ?? ($booking['name'] ?? '')),
                'customer_bank_number'      => (string)($validated['customer_bank_number']  ?? ''),
                'payment_method'            => $normalizedMethod,
                'is_paid'                   => false, // Default false, akan di-update via webhook/callback
            ]);

            // Catat CouponUsage kalau ada metadata kupon & discount
            // (logika kupon sudah ditangani di controller, jadi di sini cukup menjaga idempotensi)

            return $sub->id;
        });

        return $subId;
    }

    // Fitur grup/sharing dimatikan: helper lama untuk group dihapus.

    protected function findValidCoupon(?string $rawCode, Product $product, ?ProductPackage $package, int $subtotal, string $email): ?\App\Models\Coupon
    {
        if (!$rawCode) return null;

        $code = mb_strtoupper(trim($rawCode)); // case-insensitive
        $coupon = \App\Models\Coupon::whereRaw('UPPER(code)=?', [$code])->first();
        if (!$coupon) return null;

        if (!$coupon->is_active || !$coupon->isWithinWindow()) return null;

        if (!$coupon->appliesToProduct((int) $product->id)) return null;

        if ($subtotal < (int) ($coupon->min_amount ?? 0)) return null;

        if (!is_null($coupon->max_uses) && (int) $coupon->usage_count >= (int) $coupon->max_uses) return null;

        if (!is_null($coupon->max_uses_per_user)) {
            $used = \App\Models\CouponUsage::where('coupon_id', $coupon->id)->where('email', $email)->count();
            if ($used >= $coupon->max_uses_per_user) return null;
        }

        return $coupon;
    }

    protected function computeDiscount(\App\Models\Coupon $coupon, int $subtotal): int
    {
        if ($coupon->type === 'percent') {
            $pct = max(0, min(100, (int)$coupon->value));
            return (int) floor($subtotal * $pct / 100);
        }
        // fixed
        return max(0, min($subtotal, (int)$coupon->value));
    }

    /**
     * Finalize a paid subscription (idempotent).
     * Marks subscription as paid and updates payment-related fields.
     *
     * @param ProductSubscription $subscription
     * @param array $attributes Additional attributes to update (e.g., gateway_payment_type)
     * @return void
     */
    public function finalizePaidSubscription(ProductSubscription $subscription, array $attributes = []): void
    {
        // Idempotent: if already paid, just update attributes if needed
        $wasAlreadyPaid = $subscription->is_paid;

        if ($wasAlreadyPaid && empty($attributes)) {
            return;
        }

        $updateData = array_merge([
            'is_paid' => true,
            'paid_at' => $subscription->paid_at ?? now(),
        ], array_filter($attributes, fn($value) => !is_null($value)));

        $subscription->update($updateData);

        Log::info('Subscription finalized as paid', [
            'subscription_id' => $subscription->id,
            'booking_trx_id' => $subscription->booking_trx_id,
            'gateway_order_id' => $subscription->gateway_order_id,
        ]);

        // Send email notifications only if this is the first time being marked as paid
        if (!$wasAlreadyPaid) {
            // ==========================
            // 1) WhatsApp Notifications
            // ==========================

            // Build common text parts
            $productName = $subscription->product?->name ?? '-';
            $totalText = 'Rp ' . number_format((int) $subscription->total_amount, 0, ',', '.');

            // Send WhatsApp to customer (best effort, email tetap jalan sebagai fallback)
            if (!empty($subscription->phone)) {
                try {
                    $customerPhone = $this->normalizePhoneForWhatsapp($subscription->phone);

                    $msgCustomer = sprintf(
                        "Halo %s,\n\n" .
                            "Pembayaran untuk pesanan #%s sudah kami terima.\n" .
                            "Produk: %s\n" .
                            "Total: %s\n\n" .
                            "Terima kasih telah menggunakan Pakebareng.",
                        $subscription->name ?? 'Pelanggan',
                        $subscription->booking_trx_id,
                        $productName,
                        $totalText
                    );

                    Whatsapp::to($customerPhone)
                        ->message($msgCustomer)
                        ->send();

                    Log::info('WhatsApp customer notification sent', [
                        'subscription_id' => $subscription->id,
                        'phone' => $customerPhone,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Failed to send WhatsApp to customer', [
                        'subscription_id' => $subscription->id,
                        'raw_phone' => $subscription->phone,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // Send WhatsApp to admin (menggunakan env ADMIN_WHATSAPP)
            $adminPhoneRaw = env('ADMIN_WHATSAPP');
            if (!empty($adminPhoneRaw)) {
                try {
                    $adminPhone = $this->normalizePhoneForWhatsapp($adminPhoneRaw);

                    $msgAdmin = sprintf(
                        "[Pesanan Baru Dibayar]\n" .
                            "ID: #%s\n" .
                            "Nama: %s\n" .
                            "Produk: %s\n" .
                            "Total: %s",
                        $subscription->booking_trx_id,
                        $subscription->name ?? '-',
                        $productName,
                        $totalText
                    );

                    Whatsapp::to($adminPhone)
                        ->message($msgAdmin)
                        ->send();

                    Log::info('WhatsApp admin notification sent', [
                        'subscription_id' => $subscription->id,
                        'phone' => $adminPhone,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Failed to send WhatsApp to admin', [
                        'subscription_id' => $subscription->id,
                        'raw_phone' => $adminPhoneRaw,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // ==================
            // 2) Email (existing)
            // ==================
            // Send email to customer
            if ($subscription->email) {
                try {
                    $customer = User::where('email', $subscription->email)->first();
                    if ($customer) {
                        $customer->notify(new \App\Notifications\Customer\OrderConfirmed($subscription));
                        Log::info('Customer notification sent', [
                            'subscription_id' => $subscription->id,
                            'email' => $subscription->email,
                        ]);
                    } else {
                        // If customer is not registered, send email directly
                        Notification::route('mail', $subscription->email)
                            ->notify(new \App\Notifications\Customer\OrderConfirmed($subscription));
                        Log::info('Guest customer notification sent', [
                            'subscription_id' => $subscription->id,
                            'email' => $subscription->email,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send customer notification', [
                        'subscription_id' => $subscription->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // Send email to admin users
            try {
                $admins = User::where('is_admin', true)->get();
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new \App\Notifications\Admin\NewSubscriptionCreated($subscription));
                    Log::info('Admin notifications sent', [
                        'subscription_id' => $subscription->id,
                        'admin_count' => $admins->count(),
                    ]);
                } else {
                    Log::warning('No admin users found to notify', [
                        'subscription_id' => $subscription->id,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send admin notification', [
                    'subscription_id' => $subscription->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Normalisasi nomor telepon agar cocok dengan format internasional WhatsApp.
     * Contoh: 0812xxxx -> 62812xxxx, 62812xxxx tetap.
     */
    protected function normalizePhoneForWhatsapp(string $rawPhone): string
    {
        // Hapus semua karakter non-digit
        $phone = preg_replace('/\D+/', '', $rawPhone) ?? '';

        if ($phone === '') {
            return $rawPhone;
        }

        // Jika diawali 0, ganti dengan 62 (Indonesia)
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
