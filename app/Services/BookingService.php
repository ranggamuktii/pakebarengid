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
use Illuminate\Support\Facades\URL;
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

        $durVal  = (int) $detail->duration_value;
        $durUnit = (string) $detail->duration_unit;
        $price   = (int) $detail->price;

        $booking = [
            'product_id'                 => $product->id,
            'product_name'               => $product->name,

            'product_package_id'         => $detail->product_package_id,
            'product_package_detail_id'  => $detail->id,
            'package_name'               => $detail->package->name,
            'seats'                      => (int) ($detail->package->seats ?? 1),

            'duration_value'             => $durVal,
            'duration_unit'              => $durUnit,
            'duration'                   => $durVal . ' ' . $durUnit, // untuk kompat paymentStore

            'price'                      => $price,      // generik
            'price_per_person'           => $price,      // agar paymentStore selalu punya nilai

            // data customer
            'name'                       => $customer['name'],
            'email'                      => $customer['email'],
            'phone'                      => $customer['phone'],

            'sub_total'                  => $price,
            'total_amount'               => $price,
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
        // Ambil seats/capacity dengan fallback aman
        $package = !empty($sub->product_package_id) ? ProductPackage::find($sub->product_package_id) : null;
        $product = Product::find($sub->product_id);

        $cap = null;
        if ($package && !empty($package->seats)) {
            $cap = (int) $package->seats;
        } elseif ($product && !empty($product->capacity)) {
            $cap = (int) $product->capacity;
        }
        $cap = max((int)($cap ?? 1), 1);

        /**
         * Skema tabel SubscriptionGroup:
         * 1) Baru  : product_id, product_subscription_id, max_capacity, participant_count
         * 2) Lama  : product_id, product_package_id, max_capacity, current_capacity, status
         *
         * Coba skema baru dulu; jika gagal → fallback skema lama.
         */
        try {
            // === Skema BARU
            $group = SubscriptionGroup::create([
                'product_id'              => $sub->product_id,
                'product_subscription_id' => $sub->id,
                'max_capacity'            => $cap,
                'participant_count'       => 0,
            ]);

            // Buat peserta pertama (JANGAN gunakan product_subscription_id di participants)
            if (class_exists(GroupParticipant::class)) {
                GroupParticipant::firstOrCreate(
                    [
                        'subscription_group_id' => $group->id,
                        'email'                 => $sub->email,
                    ],
                    [
                        'booking_trx_id'        => $sub->booking_trx_id ?? null, // jika kolom ada, aman diisi
                        'name'                  => $sub->name ?? null,
                    ]
                );

                // Naikkan participant_count jika kolom ada
                try {
                    $group->increment('participant_count');
                } catch (\Throwable $ignored) {
                }
            }

            return;
        } catch (\Throwable $e) {
            // === Skema LAMA (fallback)
            try {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $sub->product_package_id ?? null,
                    'max_capacity'       => $cap,
                    'status'             => 'active',
                ]);

                if (class_exists(GroupParticipant::class)) {
                    GroupParticipant::firstOrCreate(
                        [
                            'subscription_group_id' => $group->id,
                            'email'                 => $sub->email,
                        ],
                        [
                            'booking_trx_id'        => $sub->booking_trx_id ?? null,
                            'name'                  => $sub->name ?? null,
                        ]
                    );

                    // current_capacity +1 jika kolom tersedia
                    try {
                        $group->increment('current_capacity');
                    } catch (\Throwable $ignored) {
                    }
                }
            } catch (\Throwable $e2) {
                Log::error('Auto place to group failed', [
                    'primary'  => $e->getMessage(),
                    'fallback' => $e2->getMessage(),
                ]);
            }
        }
    }
    public function paymentStore(array $validated): ?int
    {
        $booking = Session::get('booking_data');
        if (!$booking) {
            Log::error('No booking data found in session.');
            return null;
        }

        $subId = DB::transaction(function () use ($validated, $booking) {
            // Map method -> nama bank
            $paymentMethod = strtolower($validated['payment_method'] ?? '');

            $aliases = [
                // e-wallet from UI → internal
                'ewallet_gopay'     => 'ew_gopay',
                'ewallet_ovo'       => 'ew_ovo',
                'ewallet_dana'      => 'ew_dana',
                'ewallet_shopeepay' => 'ew_shopeepay',
                'ewallet_linkaja'   => 'ew_linkaja',
                'ewallet_sakuku'    => 'ew_sakuku',

                // minimarket from UI → internal
                'indomaret'         => 'mm_indomaret',
                'alfamart'          => 'mm_alfamart',
            ];

            $normalizedMethod = $aliases[$paymentMethod] ?? $paymentMethod;

            $bankMap = [
                'qris'              => 'QRIS',
                'va_bca'            => 'BCA',
                'va_bri'            => 'BRI',
                'va_bni'            => 'BNI',
                'va_mandiri'        => 'Mandiri',
                'va_cimb'           => 'CIMB Niaga',
                'va_permata'        => 'Permata',
                'va_maybank'        => 'Maybank',
                'va_megasyariah'    => 'Bank Mega/Syariah',
                'va_btn'            => 'BTN',
                'va_danamon'        => 'Danamon',

                // internal e-wallet keys (legacy-compatible)
                'ew_gopay'          => 'GoPay',
                'ew_ovo'            => 'OVO',
                'ew_dana'           => 'DANA',
                'ew_shopeepay'      => 'ShopeePay',
                'ew_linkaja'        => 'LinkAja',
                'ew_sakuku'         => 'Sakuku',

                // internal minimarket keys (legacy-compatible)
                'mm_indomaret'      => 'Indomaret',
                'mm_alfamart'       => 'Alfamart',
            ];

            // resolve friendly bank/wallet name
            $customerBankName    = $validated['customer_bank_name'] ?? ($normalizedMethod ? ($bankMap[$normalizedMethod] ?? strtoupper($normalizedMethod)) : 'N/A');
            $customerBankAccount = (string)($validated['customer_bank_account'] ?? ($booking['name'] ?? ''));
            $customerBankNumber  = (string)($validated['customer_bank_number']  ?? '');

            $priceForDb    = $booking['price_per_person'] ?? $booking['price'] ?? 0;
            $durationForDb = (int)(
                $booking['duration_value']
                ?? (is_numeric($booking['duration'] ?? null)
                    ? $booking['duration']
                    : preg_replace('/\D+/', '', (string)($booking['duration'] ?? 0))
                )
            );

            $payload = [
                'name'                      => $booking['name'],
                'email'                     => $booking['email'],
                'phone'                     => $booking['phone'],
                'product_id'                => $booking['product_id'],
                'product_package_id'        => $booking['product_package_id'] ?? null,
                'product_package_detail_id' => $booking['product_package_detail_id'] ?? null,
                'duration'                  => $durationForDb,
                'price'                     => $priceForDb,
                'total_amount'              => $booking['total_amount'],
                'customer_bank_name'        => $customerBankName,
                'customer_bank_account'     => $customerBankAccount,
                'customer_bank_number'      => $customerBankNumber,
                'payment_method'            => $normalizedMethod,
                'is_paid'                   => true, // auto-approve
            ];

            $sub = ProductSubscription::create($payload);

            // Auto group
            $this->autoPlaceToGroup($sub);

            return $sub->id;
        });

        // === AFTER COMMIT ===
        try {
            $sub = ProductSubscription::with('product')->find($subId);
            if ($sub) {
                // 1) Notifikasi admin (database + email)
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

                try {
                    \Illuminate\Support\Facades\Notification::route('mail', $sub->email)
                        ->notify(new \App\Notifications\Customer\OrderConfirmed($sub));
                } catch (\Throwable $e) {
                    Log::warning('Send customer email failed', ['error' => $e->getMessage()]);
                }

                // 2) WhatsApp via Fonnte (customer + admin)
                if (config('services.fonnte.enabled') && filled(config('services.fonnte.token'))) {
                    try {
                        /** @var \App\Services\FonnteService $wa */
                        $wa = app(\App\Services\FonnteService::class);

                        // Signed URL berlaku 7 hari (atur sesuai kebutuhan) :contentReference[oaicite:2]{index=2}
                        $signedUrl = URL::temporarySignedRoute(
                            'front.check_booking_auto',
                            now()->addDays(7),
                            ['booking_trx_id' => $sub->booking_trx_id]
                        );

                        // (opsional) link langsung ke halaman produk
                        $productUrl = $sub->product?->slug
                            ? route('front.details', $sub->product->slug)
                            : url('/');

                        $adminWhatsapp = config('services.support.whatsapp');
                        $adminEmail    = config('services.support.email');
                        $websiteUrl    = config('services.support.website');
                        $promoCode     = config('services.support.promo');

                        // Pesan ke customer
                        $msgCustomer =
                            "*Konfirmasi Pesanan Berhasil*\n" .
                            "_" . ($sub->product->name ?? '-') . " - {$sub->booking_trx_id}_" . "\n\n" .

                            "Halo {$sub->name},\n" .
                            "Terima kasih! Pesanan Anda telah kami terima dan berhasil dikonfirmasi.\n\n" .

                            "*Rincian Pesanan:*\n" .
                            "*- Kode Booking:* `{$sub->booking_trx_id}`\n" .
                            "*- Produk:* " . ($sub->product->name ?? '-') . "\n" .
                            "*- Total Pembayaran:* Rp " . number_format((int)$sub->total_amount, 0, ',', '.') . "\n\n" .

                            "*Cara Melihat Detail Pesanan:*\n" .
                            "Anda dapat melihat status pesanan melalui akun Anda di website kami:\n" .
                            "1. Login lalu masuk ke menu *\"Langganan Saya\"*.\n" .
                            "2. Pilih transaksi dengan kode booking di atas.\n\n" .
                            "Atau, akses cepat melalui tautan aman berikut:\n" .
                            "{$signedUrl}\n\n" .

                            "*PENTING (Untuk Klaim Garansi):*\n" .
                            "Mohon *lakukan screenshot (tangkap layar)* halaman profil Akun Anda yang menunjukkan nama/email terdaftar. Simpan bukti ini dan kirimkan ke WhatsApp Admin saat Anda perlu melakukan klaim garansi.\n\n" .

                            "*Butuh Bantuan?*\n" .
                            "Hubungi kami melalui:\n" .
                            "*- WhatsApp:* {$adminWhatsapp}\n" .
                            "*- Email:* {$adminEmail}\n" .
                            "*- Website:* {$websiteUrl}\n\n" .

                            "Terima kasih atas kepercayaan Anda! ✨\n" .
                            "---\n" .
                            "_Psst... Gunakan kode `{$promoCode}` untuk mendapatkan diskon 10% pada pesanan berikutnya!_";

                        // Gunakan countryCode '62' (default) agar target '08xxxx' diprefix otomatis
                        $wa->send($sub->phone, $msgCustomer, ['countryCode' => config('services.fonnte.country', '62')]);

                        // — opsional: broadcast ke admin (CSV env: FONNTE_ADMIN_NUMBERS=62812xxxx,62895xxxx)
                        $adminsCsv = env('FONNTE_ADMIN_NUMBERS');
                        if ($adminsCsv) {
                            $msgAdmin =
                                "[PESANAN BARU] {$sub->booking_trx_id}\n" .
                                "{$sub->name} ({$sub->email})\n" .
                                "Produk: " . ($sub->product->name ?? '-') . "\n" .
                                "Total: Rp " . number_format((int)$sub->total_amount, 0, ',', '.');
                            $wa->sendToMany($adminsCsv, $msgAdmin);
                        }
                    } catch (\Throwable $e) {
                        Log::warning('Send WhatsApp via Fonnte failed', ['error' => $e->getMessage()]);
                    }
                }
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

        if (!empty($package->is_private)) {
            // Private: selalu grup baru
            $group = SubscriptionGroup::create([
                'product_id'         => $sub->product_id,
                'product_package_id' => $package->id,
                'max_capacity'       => $cap,
                'status'             => 'active',
            ]);
        } else {
            // Patungan: cari grup yang belum penuh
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

            // Gunakan is_private (tetap kompatibel bila field 'type' ada)
            $isPrivate = isset($package->is_private)
                ? (bool) $package->is_private
                : ($package->type ?? null) === 'private';

            $cap = max((int) ($package->seats ?? 1), 1);

            if ($isPrivate) {
                $group = SubscriptionGroup::create([
                    'product_id'         => $sub->product_id,
                    'product_package_id' => $package->id,
                    'max_capacity'       => $cap,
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
                    'schema'               => 'old',
                ];
            });

        $all = $newGroupsMapped->merge($oldGroups)
            // buang grup yang tidak bisa dipetakan ke package manapun
            ->filter(fn($x) => !empty($x['product_package_id']))
            ->values();

        // Kelompokkan per product_package_id
        $grouped = $all->groupBy('product_package_id')->map(function ($items) {
            // Normalisasi struktur untuk Blade
            return $items->map(function ($row) {
                /** @var \App\Models\SubscriptionGroup $g */
                $g = $row['group'];
                $participants = $g->groupParticipants ?? collect();
                return [
                    'id'                 => $g->id,
                    'max_capacity'       => (int)$row['max_capacity'],
                    'participant_count'  => (int)$row['participant_count'],
                    'participants'       => $participants, // collection of GroupParticipant
                    'schema'             => $row['schema'],
                ];
            })->values();
        })->toArray();

        // Hasil: [ package_id => [ [id, max_capacity, participant_count, participants, schema], ... ] ]
        return $grouped;
    }
}
