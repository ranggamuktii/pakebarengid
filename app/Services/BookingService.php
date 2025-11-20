<?php

namespace App\Services;

use App\Models\GroupParticipant;
use App\Models\Product;
use App\Models\ProductSubscription;
use App\Models\ProductPackage;
use App\Models\ProductPackageDetail;
use App\Models\SubscriptionGroup;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;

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

    protected function autoPlaceToGroup(ProductSubscription $sub): void
    {
        DB::transaction(function () use ($sub) {
            // 1) Resolve product & package
            $product = Product::find($sub->product_id);

            $package = null;
            if ($sub->product_package_id) {
                $package = ProductPackage::find($sub->product_package_id);
            } elseif ($sub->product_package_detail_id) {
                $det = ProductPackageDetail::with('package')->find($sub->product_package_detail_id);
                $package = $det?->package;
            }

            $nextSeq = (int) DB::table('subscription_groups')
                ->where('product_id', $sub->product_id)
                ->lockForUpdate()
                ->max('seq_no');

            // 2) Kapasitas (seats) dengan fallback ke product->capacity
            $cap = $package && $package->seats ? (int)$package->seats
                : ($product && $product->capacity ? (int)$product->capacity : 1);
            $cap = max($cap, 1);

            // 3) Deteksi private vs patungan
            $isPrivate = isset($package->is_private)
                ? (bool)$package->is_private
                : (($package->type ?? null) === 'private');

            // 4) PRIVATE → selalu buat group baru
            if ($isPrivate) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_subscription_id' => $sub->id,
                    'product_package_id' => $package?->id,
                    'max_capacity'       => $cap,
                    'participant_count'  => 0,
                    'seq_no'             => $nextSeq + 1,
                ]);

                GroupParticipant::firstOrCreate(
                    ['subscription_group_id' => $group->id, 'email' => $sub->email],
                    ['name' => $sub->name ?? null, 'booking_trx_id' => $sub->booking_trx_id ?? null]
                );

                if (Schema::hasColumn('subscription_groups', 'participant_count')) {
                    $group->increment('participant_count');
                } elseif (Schema::hasColumn('subscription_groups', 'current_capacity')) {
                    $group->increment('current_capacity');
                }
                return;
            }

            // 5) PATUNGAN → cari grup existing (paket sama) yang belum penuh
            $query = SubscriptionGroup::query()
                ->where('product_id', $sub->product_id)
                ->when($package?->id, fn($q) => $q->where('product_package_id', $package->id))
                ->orderBy('id')
                ->lockForUpdate();

            // constraint "belum penuh" — kondisional berdasarkan kolom yang ada
            $hasParticipant = Schema::hasColumn('subscription_groups', 'participant_count');
            $hasCurrent     = Schema::hasColumn('subscription_groups', 'current_capacity');

            if ($hasParticipant && $hasCurrent) {
                $query->where(function ($qq) {
                    $qq->whereColumn('participant_count', '<', 'max_capacity')
                        ->orWhereColumn('current_capacity', '<', 'max_capacity');
                });
            } elseif ($hasParticipant) {
                $query->whereColumn('participant_count', '<', 'max_capacity');
            } elseif ($hasCurrent) {
                $query->whereColumn('current_capacity', '<', 'max_capacity');
            } else {
                // tidak ada kolom kapasitas terpakai → paksa tidak match agar bikin grup baru
                $query->whereRaw('1=0');
            }

            $group = $query->first();

            // 6) Fallback: skema “baru” — grup hanya punya product_subscription_id
            if (!$group && Schema::hasColumn('subscription_groups', 'product_subscription_id')) {
                $group = SubscriptionGroup::query()
                    // PERHATIAN: tidak mengalias subscription_groups agar SoftDeletes scope aman
                    ->join('product_subscriptions as ps', 'ps.id', '=', 'subscription_groups.product_subscription_id')
                    ->where('subscription_groups.product_id', $sub->product_id)
                    ->when($package?->id, fn($q) => $q->where('ps.product_package_id', $package->id))
                    ->orderBy('subscription_groups.id')
                    ->lockForUpdate()
                    ->select('subscription_groups.*')
                    ->first();

                if ($group) {
                    // Pastikan belum penuh (cek manual sesuai kolom yang ada)
                    $filled = 0;
                    if ($hasParticipant && isset($group->participant_count)) {
                        $filled = (int) $group->participant_count;
                    } elseif ($hasCurrent && isset($group->current_capacity)) {
                        $filled = (int) $group->current_capacity;
                    }
                    if ($filled >= (int) $group->max_capacity) {
                        $group = null;
                    }
                }
            }

            // 7) Jika tetap tidak ada grup → buat baru (paket sama)
            if (!$group) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_subscription_id' => $sub->id,
                    'product_package_id' => $package?->id,
                    'max_capacity'       => $cap,
                    'participant_count'  => 0,
                    'seq_no'             => $nextSeq + 1,
                ]);
            }

            // 8) Tambahkan participant (hindari duplikat per email di group)
            GroupParticipant::firstOrCreate(
                ['subscription_group_id' => $group->id, 'email' => $sub->email],
                ['name' => $sub->name ?? null, 'booking_trx_id' => $sub->booking_trx_id ?? null]
            );

            // 9) Increment kapasitas sesuai kolom yang tersedia
            if ($hasParticipant) {
                $group->increment('participant_count');
            } elseif ($hasCurrent) {
                $group->increment('current_capacity');
            }
        });
    }

    public function paymentStore(array $validated): ?int
    {
        $booking = Session::get('booking_data');
        if (!$booking) {
            Log::error('No booking data found in session.');
            return null;
        }

        $subId = DB::transaction(function () use ($validated, $booking) {
            $product = \App\Models\Product::findOrFail($booking['product_id']);

            $package = !empty($booking['product_package_id'])
                ? \App\Models\ProductPackage::find($booking['product_package_id'])
                : null;

            if (!$package && !empty($booking['product_package_detail_id'])) {
                $det     = \App\Models\ProductPackageDetail::with('package')->find($booking['product_package_detail_id']);
                $package = $det?->package;
            }

            // Normalisasi payment method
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

            $customerBankName    = $validated['customer_bank_name'] ?? ($normalizedMethod ? ($bankMap[$normalizedMethod] ?? strtoupper($normalizedMethod)) : 'N/A');
            $customerBankAccount = (string)($validated['customer_bank_account'] ?? ($booking['name'] ?? ''));
            $customerBankNumber  = (string)($validated['customer_bank_number']  ?? '');

            // ===== Snapshot pricing =====
            $perSeat   = (int)($booking['price_per_person'] ?? $booking['price'] ?? 0); // per-seat untuk sharing; total untuk private
            $seats     = (int)($booking['seats'] ?? ($package->seats ?? 1));
            $isPrivate = (bool)($package->is_private ?? false);

            $durationForDb = (int)(
                $booking['duration_value']
                ?? (is_numeric($booking['duration'] ?? null)
                    ? $booking['duration']
                    : preg_replace('/\D+/', '', (string)($booking['duration'] ?? 0))
                )
            );

            $subtotalPerSeat   = $perSeat;                            // basis diskon (sesuai requirement)
            $subtotalOverall   = $isPrivate ? $perSeat : ($perSeat * max(1, $seats));

            // ===== Kupon dari session (jika ada) =====
            $couponIdInSession   = $booking['coupon_id']      ?? null;
            $couponCodeInSession = $booking['coupon_code']    ?? ($booking['coupon'] ?? null);
            $discountInSession   = isset($booking['discount_amount']) ? (int)$booking['discount_amount'] : null; // overall
            $totalInSession      = isset($booking['total_amount'])    ? (int)$booking['total_amount']    : null; // overall

            /** @var \App\Models\Coupon|null $coupon */
            $coupon        = null;
            $discountTotal = 0;   // overall discount
            $finalTotal    = null; // overall total

            if ($couponIdInSession) {
                $coupon = \App\Models\Coupon::find($couponIdInSession);
            } elseif (!empty($couponCodeInSession)) {
                $coupon = \App\Models\Coupon::where('code', trim($couponCodeInSession))->first();
            }

            if ($coupon) {
                // Jika controller sudah menghitung (overall), pakai itu
                if (!is_null($discountInSession) || !is_null($totalInSession)) {
                    $finalTotal    = !is_null($totalInSession) ? (int)$totalInSession : max(0, $subtotalOverall - (int)$discountInSession);
                    $discountTotal = !is_null($discountInSession) ? (int)$discountInSession : max(0, $subtotalOverall - $finalTotal);
                } else {
                    // Hitung di sini: DISKON PER SEAT untuk sharing
                    $packageType = $isPrivate ? 'private' : 'sharing';
                    $check = $coupon->validateFor(
                        productId: (int)$product->id,
                        subtotal: (int)$subtotalPerSeat,       // per-seat basis!
                        packageType: $packageType,
                        customerEmail: (string)($booking['email'] ?? '')
                    );

                    if (!empty($check['ok'])) {
                        $perSeatDiscount = (int)($check['discount'] ?? 0);
                        $perSeatTotal    = (int)($check['total']    ?? $subtotalPerSeat);

                        $discountTotal = $isPrivate ? $perSeatDiscount : ($perSeatDiscount * max(1, $seats));
                        $finalTotal    = $isPrivate ? $perSeatTotal    : ($perSeatTotal    * max(1, $seats));
                    } else {
                        // kupon tidak valid → abaikan
                        $coupon        = null;
                        $discountTotal = 0;
                        $finalTotal    = null;
                    }
                }
            }

            if (is_null($finalTotal)) {
                // tanpa kupon
                $finalTotal = $subtotalOverall;
            }
            $finalTotal    = max(0, (int)$finalTotal);
            $discountTotal = max(0, (int)$discountTotal);

            // ===== Simpan subscription =====
            /** @var \App\Models\ProductSubscription $sub */
            $sub = \App\Models\ProductSubscription::create([
                'user_id'                   => Auth::id(),
                'name'                      => $booking['name'],
                'email'                     => $booking['email'],
                'phone'                     => $booking['phone'],
                'product_id'                => $booking['product_id'],
                'product_package_id'        => $booking['product_package_id'] ?? null,
                'product_package_detail_id' => $booking['product_package_detail_id'] ?? null,
                'duration'                  => $durationForDb,
                'price'                     => $perSeat,       // unit price: per-seat (sharing) / total (private)
                'total_amount'              => $finalTotal,    // overall total setelah diskon
                'customer_bank_name'        => $customerBankName,
                'customer_bank_account'     => $customerBankAccount,
                'customer_bank_number'      => $customerBankNumber,
                'payment_method'            => $normalizedMethod,
                'is_paid'                   => true, // auto-approve
                'coupon_id'                 => $coupon?->id,
                'coupon_code'               => $coupon?->code,
                'discount_amount'           => $discountTotal, // overall discount
            ]);

            // ===== Catat pemakaian kupon (single source, idempotent) =====
            if ($coupon && $discountTotal > 0) {
                \App\Models\CouponUsage::firstOrCreate(
                    [
                        'coupon_id'               => $coupon->id,
                        'product_subscription_id' => $sub->id,
                    ],
                    [
                        'email'           => $sub->email,
                        'phone'           => $sub->phone,
                        'discount_amount' => (int)$discountTotal,
                        'used_at'         => now(),
                    ]
                );
            }

            // Auto place ke group
            $this->autoPlaceToGroup($sub);

            return $sub->id;
        });

        // === AFTER COMMIT ===
        try {
            $sub = \App\Models\ProductSubscription::with('product')->find($subId);
            if ($sub) {
                // Notifikasi admin
                try {
                    $admins = \App\Models\User::where('is_admin', true)->get();
                    if ($admins->isNotEmpty()) {
                        \Illuminate\Support\Facades\Notification::send(
                            $admins,
                            new \App\Notifications\Admin\NewSubscriptionCreated($sub)
                        );
                    }
                } catch (\Throwable $e) {
                    Log::warning('Send admin notification failed', ['error' => $e->getMessage()]);
                }

                // Email ke customer
                try {
                    \Illuminate\Support\Facades\Notification::route('mail', $sub->email)
                        ->notify(new \App\Notifications\Customer\OrderConfirmed($sub));
                } catch (\Throwable $e) {
                    Log::warning('Send customer email failed', ['error' => $e->getMessage()]);
                }

                // ❌ Blok WA Fonnte dihapus sesuai permintaan
            }
        } catch (\Throwable $e) {
            Log::warning('Post-commit handlers failed', ['error' => $e->getMessage()]);
        }

        return $subId;
    }

    public function getBookingDetailsWithGroupAndCapacity(array $validatedData): ?array
    {
        $booking = ProductSubscription::with(['product'])
            ->where('booking_trx_id', $validatedData['booking_trx_id'])
            ->when(!empty($validatedData['phone']), fn($q) => $q->where('phone', $validatedData['phone']))
            ->first();

        if (!$booking) return null;

        // 1) Skema baru: link langsung di subscription_groups
        $subscriptionGroup = SubscriptionGroup::where('product_subscription_id', $booking->id)
            ->with(['groupParticipants', 'groupMessages'])
            ->first();

        // 2) Fallback skema lama: cari via group_participants (PASTIKAN tidak pakai kolom yang tidak ada)
        if (!$subscriptionGroup) {
            $participant = GroupParticipant::where('booking_trx_id', $booking->booking_trx_id)->first();

            if ($participant) {
                $subscriptionGroup = $participant->subscriptionGroup()
                    ->with(['groupParticipants', 'groupMessages'])
                    ->first();
            }
        }

        // Kapasitas
        $productCapacity = 0;
        if ($subscriptionGroup) {
            if (!empty($subscriptionGroup->max_capacity)) {
                $productCapacity = (int) $subscriptionGroup->max_capacity;
            } elseif (!empty($subscriptionGroup->product_package_id)) {
                $pkg = ProductPackage::find($subscriptionGroup->product_package_id);
                if ($pkg && $pkg->seats) $productCapacity = (int) $pkg->seats;
            }
        }
        if ($productCapacity <= 0) {
            $productCapacity = (int) ($booking->product->capacity ?? 1);
        }

        // Jumlah peserta
        $totalparticipants = 0;
        if ($subscriptionGroup) {
            $totalparticipants = $subscriptionGroup->groupParticipants
                ? $subscriptionGroup->groupParticipants->count()
                : ((int) ($subscriptionGroup->participant_count ?? 0));
        }

        $remainingSlots = max(0, $productCapacity - $totalparticipants);

        return [
            'bookingDetails'    => $booking,
            'subscriptionGroup' => $subscriptionGroup,
            'productCapacity'   => $productCapacity,
            'totalparticipants' => $totalparticipants,
            'remainingSlots'    => $remainingSlots,
        ];
    }

    public function placeToGroup(int $subscriptionId, ProductPackage $package): void
    {
        $sub = ProductSubscription::findOrFail($subscriptionId);
        $cap = max((int) ($package->seats ?? 1), 1);

        $nextSeq = (int) DB::table('subscription_groups')
            ->where('product_id', $sub->product_id)
            ->lockForUpdate()
            ->max('seq_no');

        if (!empty($package->is_private)) {
            $group = SubscriptionGroup::create([
                'product_id'               => $sub->product_id,
                'product_subscription_id'  => $sub->id,
                'product_package_id'       => $package->id,
                'max_capacity'             => $cap,
                'participant_count'        => 0,
                'seq_no'                   => $nextSeq + 1,
            ]);
        } else {
            $group = SubscriptionGroup::where('product_id', $sub->product_id)
                ->where('product_package_id', $package->id)
                ->whereColumn('participant_count', '<', 'max_capacity')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (!$group) {
                $group = SubscriptionGroup::create([
                    'product_id'               => $sub->product_id,
                    'product_subscription_id'  => $sub->id,
                    'product_package_id'       => $package->id,
                    'max_capacity'             => $cap,
                    'participant_count'        => 0,
                    'seq_no'                   => $nextSeq + 1,
                ]);
            }
        }

        GroupParticipant::firstOrCreate([
            'subscription_group_id'   => $group->id,
            'product_subscription_id' => $sub->id,
            'email'                   => $sub->email,
        ]);

        $group->increment('participant_count');
    }

    public function placeToGroupByPackage(int $productSubscriptionId, int $productPackageId): SubscriptionGroup
    {
        return DB::transaction(function () use ($productSubscriptionId, $productPackageId) {
            $sub = ProductSubscription::findOrFail($productSubscriptionId);

            $package = ProductPackage::where('id', $productPackageId)
                ->where('product_id', $sub->product_id)
                ->where('is_enabled', true)
                ->firstOrFail();

            $isPrivate = isset($package->is_private)
                ? (bool) $package->is_private
                : ($package->type ?? null) === 'private';

            $cap = max((int) ($package->seats ?? 1), 1);

            $nextSeq = (int) DB::table('subscription_groups')
                ->where('product_id', $sub->product_id)
                ->lockForUpdate()
                ->max('seq_no');

            if ($isPrivate) {
                $group = SubscriptionGroup::create([
                    'product_id'               => $sub->product_id,
                    'product_subscription_id'  => $sub->id,
                    'product_package_id'       => $package->id,
                    'max_capacity'             => $cap,
                    'participant_count'        => 0,
                    'seq_no'                   => $nextSeq + 1,
                ]);
            } else {
                $group = SubscriptionGroup::where('product_id', $sub->product_id)
                    ->where('product_package_id', $package->id)
                    ->whereColumn('participant_count', '<', 'max_capacity')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$group) {
                    $group = SubscriptionGroup::create([
                        'product_id'               => $sub->product_id,
                        'product_subscription_id'  => $sub->id,
                        'product_package_id'       => $package->id,
                        'max_capacity'             => $cap,
                        'participant_count'        => 0,
                        'seq_no'                   => $nextSeq + 1,
                    ]);
                }
            }

            GroupParticipant::firstOrCreate([
                'subscription_group_id'   => $group->id,
                'product_subscription_id' => $sub->id,
                'email'                   => $sub->email,
            ]);

            $group->increment('participant_count');

            return $group;
        });
    }


    public function getGroupsByProductForDetails(int $productId): array
    {
        // Ambil grup skema BARU: punya product_subscription_id (tanpa product_package_id)
        $newGroups = \App\Models\SubscriptionGroup::query()
            ->where('product_id', $productId)
            ->whereNotNull('product_subscription_id')
            ->with(['groupParticipants']) // load peserta
            ->get();

        // Join ke ProductSubscription agar tahu package_id-nya
        $newGroupsMapped = $newGroups->map(function ($g) {
            $sub = \App\Models\ProductSubscription::select(['id', 'product_package_id'])
                ->find($g->product_subscription_id);

            // Jika tidak ketemu, fallback package_id = null
            $pkgId = $sub?->product_package_id;

            return [
                'group'                => $g,
                'product_package_id'   => $pkgId,
                'max_capacity'         => (int)($g->max_capacity ?? 0),
                'participant_count'    => $g->groupParticipants?->count()
                    ?? (int)($g->participant_count ?? 0),
                'seq_no'              => (int)($g->seq_no ?? 0),
                'schema'               => 'new',
            ];
        });

        // Ambil grup skema LAMA: punya product_package_id langsung
        $oldGroups = \App\Models\SubscriptionGroup::query()
            ->where('product_id', $productId)
            ->whereNotNull('product_package_id')
            ->with(['groupParticipants'])
            ->get()
            ->map(function ($g) {
                return [
                    'group'                => $g,
                    'product_package_id'   => (int)$g->product_package_id,
                    'max_capacity'         => (int)($g->max_capacity ?? 0),
                    // beberapa skema lama pakai current_capacity/participant_count
                    'participant_count'    => $g->groupParticipants?->count()
                        ?? (int)($g->participant_count ?? 0)
                        ?? (int)($g->current_capacity ?? 0),
                    'seq_no'              => (int)($g->seq_no ?? 0),
                    'schema'               => 'old',
                ];
            });

        $all = $newGroupsMapped->merge($oldGroups)
            // buang grup yang tidak bisa dipetakan ke package manapun
            ->filter(fn($x) => !empty($x['product_package_id']))
            ->values();

        // Kelompokkan per product_package_id
        $grouped = $all->groupBy('product_package_id')->map(function ($items) {
            return $items
                ->sortBy(function ($x) {
                    $seq = (int)($x['seq_no'] ?? 0);
                    // kalau belum ada seq_no, urutkan pakai id group biar stabil
                    return $seq > 0 ? $seq : ($x['group']->id ?? PHP_INT_MAX);
                })
                ->map(function ($row) {
                    $g = $row['group'];
                    $participants = $g->groupParticipants ?? collect();
                    return [
                        'id'                => $g->id,
                        'seq_no'            => (int)($row['seq_no'] ?? 0), // <-- ikutkan
                        'max_capacity'      => (int)$row['max_capacity'],
                        'participant_count' => (int)$row['participant_count'],
                        'participants'      => $participants,
                        'schema'            => $row['schema'],
                    ];
                })
                ->values();
        })->toArray();


        // Hasil: [ package_id => [ [id, max_capacity, participant_count, participants, schema], ... ] ]
        return $grouped;
    }

    protected function findValidCoupon(?string $rawCode, Product $product, ?ProductPackage $package, int $subtotal, string $email): ?\App\Models\Coupon
    {
        if (!$rawCode) return null;

        $code = mb_strtoupper(trim($rawCode)); // case-insensitive
        $coupon = \App\Models\Coupon::whereRaw('UPPER(code)=?', [$code])->first();
        if (!$coupon) return null;

        if (!$coupon->is_active || !$coupon->isWithinWindow()) return null;

        // scope by product (null = global, otherwise must match)
        if ($coupon->product_id && (int)$coupon->product_id !== (int)$product->id) return null;

        // minimal amount
        if ($subtotal < (int)$coupon->min_amount) return null;

        // batas total penggunaan
        if (!is_null($coupon->max_uses) && $coupon->usage_count >= $coupon->max_uses) return null;

        // batas per user
        if (!is_null($coupon->max_uses_per_user)) {
            $used = \App\Models\CouponRedemption::where('coupon_id', $coupon->id)->where('email', $email)->count();
            if ($used >= $coupon->max_uses_per_user) return null;
        }

        // batasi tipe paket (sharing/private)
        if ($coupon->only_sharing && !($package && !$package->is_private)) return null;
        if ($coupon->only_private && !($package && $package->is_private)) return null;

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
}
