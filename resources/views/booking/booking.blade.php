@extends('layouts.master')

@section('content')
<x-navbar />

<main class="min-h-screen bg-slate-50">
    <div class="flex flex-col w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-6 sm:gap-8 pt-6 sm:pt-8 pb-16">
        <div id="booking-timer-meta" data-remaining-seconds="{{ $bookingWindowSeconds ?? 0 }}"
            data-redirect-url="{{ route('front.details', $product->slug) }}" class="hidden"></div>

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
            <a href="/" class="font-medium text-slate-500 hover:text-slate-700 transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('front.details', $product->slug) }}"
                class="font-medium text-slate-500 hover:text-slate-700 transition-colors truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</a>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="font-semibold text-emerald-600">Pembayaran</span>
        </nav>

        <!-- Header -->
        <div class="space-y-1">
            <h1 class="font-bold text-2xl sm:text-3xl text-slate-900">Konfirmasi Pesanan</h1>
            <p class="text-slate-600">Lengkapi pesanan untuk mulai menikmati akses premium</p>
        </div>

        @php
        $subscription = $subscription ?? null;
        $subscriptionUnitPrice = isset($subscription) ? (int) ($subscription->price ?? 0) : null;
        $subscriptionTotal = isset($subscription) ? (int) ($subscription->total_amount ?? 0) : null;
        $subscriptionDetail = isset($subscription) ? $subscription->packageDetail : null;
        $subscriptionPackage =
        optional($subscriptionDetail)->package ??
        (isset($subscription) ? optional($subscription)->package : null);

        $seatsSource = $picked['seats'] ?? ($subscriptionPackage->seats ?? 1);
        $seats = max(1, (int) $seatsSource);
        $isSharing =
        (bool) ($picked['is_sharing'] ??
        ($subscriptionPackage ? !(bool) ($subscriptionPackage->is_private ?? false) : false));

        $unitPrice = $subscriptionUnitPrice ?? (int) ($picked['price'] ?? ($basePrice ?? 0));
        $initialDiscount = (int) ($discountAmount ?? 0);
        $initialTotal = $subscriptionTotal ?? max(0, $unitPrice - $initialDiscount);
        $originalFull = $isSharing ? $unitPrice * max(1, $seats) : $unitPrice;

        $packageName = $picked['package_name'] ?? ($subscriptionPackage->name ?? null);
        $packageLabel = trim($product->name . ($packageName ? ' - ' . $packageName : ''));

        $durationValue =
        $picked['duration_value'] ??
        (isset($subscription)
        ? optional($subscriptionDetail)->duration_value ?? ($subscription->duration ?? null)
        : null);
        $durationUnit =
        $picked['duration_unit'] ??
        (isset($subscription) ? optional($subscriptionDetail)->duration_unit : null);
        $durationDisplay = '-';
        if (!empty($durationValue)) {
        $durationDisplay =
        $durationValue . ' ' . \App\Support\LocaleHelper::durationUnit($durationUnit ?? 'month');
        } elseif (!empty($product->duration ?? null)) {
        $durationDisplay = $product->duration . ' ' . \App\Support\LocaleHelper::durationUnit('month');
        }
        @endphp

        <!-- Main Grid: 2 Columns -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">

            <!-- LEFT COLUMN: Product Card + Form -->
            <div class="lg:col-span-3 space-y-6">

                <!-- Product Card -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200">
                    <div class="relative w-full h-40 sm:h-48 bg-slate-100">
                        <img src="{{ Storage::url($product->thumbnail) }}" class="w-full h-full object-cover"
                            alt="Foto produk" loading="lazy">
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0 bg-slate-100">
                                    <img src="{{ Storage::url($product->photo) }}" class="w-full h-full object-contain"
                                        alt="Ikon produk">
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-lg text-slate-900 truncate">{{ $product->name }}</h3>
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        <span>Garansi Akun</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <div class="text-xl sm:text-2xl font-bold text-slate-900">
                                    Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                </div>
                                @if ($isSharing)
                                <span class="text-xs text-slate-500">/ per orang</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warning Banner -->
                <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 p-4 rounded-xl">
                    <div class="flex items-center gap-3 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-semibold">Masukkan data dengan benar! Kami akan mengirimkan bukti pesanan ke
                            email Anda.</p>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-6">
                    <form id="checkout-form" method="POST" action="{{ route('front.booking_store', $product->slug) }}"
                        class="space-y-6">
                        @csrf
                        @if (!empty($picked))
                        <input type="hidden" name="package_detail_id" value="{{ $picked['detail_id'] }}">
                        @endif

                        <!-- Personal Information -->
                        <div class="space-y-4">
                            <h2 class="text-lg font-bold text-slate-900">Data Pemesan</h2>
                            <div class="w-16 h-1 bg-emerald-600 rounded-full"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Full Name -->
                                <div class="space-y-2">
                                    <label for="fullname" class="text-sm text-slate-700 font-medium">Nama
                                        Lengkap</label>
                                    <div class="relative">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input id="fullname" type="text" name="name"
                                            value="{{ $prefill['name'] }}"
                                            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition text-sm"
                                            placeholder="Masukkan nama lengkap" required autocomplete="name">
                                    </div>
                                </div>

                                <!-- WhatsApp Number -->
                                <div class="space-y-2">
                                    <label for="phone-number" class="text-sm text-slate-700 font-medium">Nomor
                                        WhatsApp</label>
                                    <div class="relative">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="currentColor"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884" />
                                            </svg>
                                        </div>
                                        <input id="phone-number" type="tel" name="phone"
                                            value="{{ $prefill['phone'] }}"
                                            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition text-sm"
                                            placeholder="+62 Masukkan nomor WhatsApp" required inputmode="tel"
                                            autocomplete="tel">
                                    </div>
                                </div>

                                <!-- Email Address -->
                                <div class="space-y-2">
                                    <label for="email" class="text-sm text-slate-700 font-medium">Alamat
                                        Email</label>
                                    <div class="relative">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <input id="email" type="email" name="email"
                                            value="{{ $prefill['email'] }}"
                                            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition text-sm"
                                            placeholder="Masukkan alamat email" required autocomplete="email">
                                    </div>
                                </div>

                                <!-- Coupon Code -->
                                <div class="space-y-2">
                                    <label for="coupon-input" class="text-sm text-slate-700 font-medium">Kode
                                        Kupon</label>
                                    <div class="relative">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                        </div>
                                        <input id="coupon-input" type="text" name="coupon"
                                            value="{{ old('coupon', request('coupon', $prefill['coupon'] ?? '')) }}"
                                            class="w-full pl-10 pr-24 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition text-sm"
                                            placeholder="Masukkan Kupon (opsional)" autocomplete="off">
                                        <button type="button" id="apply-coupon-btn"
                                            class="absolute inset-y-1 right-1 px-3 rounded-lg text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700 transition-colors">
                                            Terapkan
                                        </button>
                                    </div>
                                    <p id="coupon-feedback" class="text-xs"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method Section -->
                        <div class="space-y-4">
                            <h2 class="text-lg font-bold text-slate-900">Metode Pembayaran</h2>
                            <div class="w-16 h-1 bg-emerald-600 rounded-full"></div>

                            <input type="hidden" name="payment_method" id="payment_method" value="qris">
                            <input type="hidden" name="applied_coupon_code" id="applied_coupon_code"
                                value="{{ old('coupon', $prefill['coupon'] ?? '') }}">

                            <!-- QRIS Payment Box -->
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                                <div class="text-center space-y-1">
                                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">SCAN KODE
                                        QRIS</p>
                                </div>

                                <!-- Payment status (updated by JS polling) -->
                                @php
                                $isPaidInitial = isset($subscription) && $subscription->is_paid;
                                $isExpiredInitial =
                                isset($subscription) &&
                                !$isPaidInitial &&
                                $subscription->qris_expires_at &&
                                $subscription->qris_expires_at->isPast();
                                $initialStatusState = $isPaidInitial
                                ? 'success'
                                : ($isExpiredInitial
                                ? 'expired'
                                : 'pending');
                                $initialStatusLabel =
                                [
                                'success' => 'Pembayaran diterima',
                                'expired' => 'Kode QR kadaluarsa',
                                'pending' => 'Menunggu pembayaran',
                                ][$initialStatusState] ?? 'Menunggu pembayaran';
                                $statusClassMap = [
                                'success' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                'expired' => 'bg-red-50 text-red-700 border border-red-200',
                                'failed' => 'bg-red-50 text-red-700 border border-red-200',
                                'default' => 'bg-slate-100 text-slate-700 border border-slate-200',
                                ];
                                $initialStatusClass =
                                $statusClassMap[$initialStatusState] ?? $statusClassMap['default'];
                                @endphp
                                <div class="mt-2 mb-3 text-center">
                                    <span id="payment-status" data-state="{{ $initialStatusState }}"
                                        class="inline-flex items-center justify-center rounded-full px-3 py-1 text-xs font-semibold tracking-wide transition-colors {{ $initialStatusClass }}">
                                        {{ $initialStatusLabel }}
                                    </span>
                                </div>

                                <div id="qris-root">
                                    @isset($subscription)
                                    @php
                                    $expiresAt = $subscription->qris_expires_at
                                    ? $subscription->qris_expires_at->copy()
                                    : null;
                                    $expiresTimestamp = $expiresAt?->timezone('UTC')?->timestamp;
                                    @endphp

                                    <div
                                        class="mx-auto w-full max-w-[16rem] aspect-square rounded-2xl bg-white p-1 shadow-sm relative">
                                        <img id="qris-image" src="{{ $subscription->qris_url }}" alt="QRIS"
                                            class="w-full h-full object-contain rounded-lg">

                                        <div id="qris-fallback" style="display:none"
                                            class="absolute inset-0 w-full h-full rounded-lg flex flex-col items-center justify-center text-sm text-slate-600 bg-slate-100">
                                            <p class="text-sm mb-2">Gagal memuat QR.</p>
                                            <div class="flex gap-2">
                                                <a id="qris-link" href="{{ $subscription->qris_url }}"
                                                    target="_blank"
                                                    class="px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs">Buka</a>
                                                <a href="{{ $subscription->qris_url }}"
                                                    download="qris-{{ $subscription->booking_trx_id }}.png"
                                                    class="px-3 py-2 rounded-lg bg-slate-100 text-slate-800 text-xs">Unduh</a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex flex-wrap justify-center gap-3 mt-4">
                                        <button id="btn-refresh" type="button"
                                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-medium hover:border-emerald-300 hover:text-emerald-700 transition">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M4 4v6h6M20 20v-6h-6M5 15a7 7 0 0012 3M19 9a7 7 0 00-12-3" />
                                            </svg>
                                            Cek Status Pembayaran
                                        </button>
                                        <a href="{{ $subscription->qris_url }}"
                                            download="qris-{{ $subscription->booking_trx_id }}.png"
                                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
                                            Unduh QR
                                        </a>
                                    </div>

                                    <p class="text-xs text-slate-500 text-center">Status dicek otomatis setiap detik.
                                    </p>

                                    <div id="payment-data"
                                        data-status-url="{{ isset($subscription) ? route('midtrans.status', $subscription) : '' }}"
                                        data-is-paid="{{ isset($subscription) && $subscription->is_paid ? '1' : '0' }}"
                                        data-exp="{{ $expiresTimestamp ?? '' }}"
                                        data-booking-trx-id="{{ isset($subscription) ? $subscription->booking_trx_id : '' }}">
                                    </div>
                                    @else
                                    <div
                                        class="mx-auto w-full max-w-[16rem] aspect-square rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border-2 border-dashed border-slate-300 flex flex-col items-center justify-center p-4 space-y-3 text-center">
                                        <div
                                            class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-white shadow-sm flex items-center justify-center flex-shrink-0">
                                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                            </svg>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="text-sm font-semibold text-slate-700">Kode QR Belum Tersedia</p>
                                            <p class="text-[10px] sm:text-xs text-slate-500 leading-relaxed">Klik <span
                                                    class="font-semibold text-emerald-600">Bayar Sekarang</span> untuk
                                                menampilkan QR.</p>
                                        </div>
                                    </div>
                                    @endisset
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- RIGHT COLUMN: Detail Harga + Post Payment Info -->
            <aside class="lg:col-span-2">
                <div class="lg:sticky lg:top-36 space-y-4">

                    @if (($bookingWindowSeconds ?? 0) > 0)
                    <!-- Waktu Pembayaran Timer (Desktop Only) -->
                    <div class="hidden lg:flex bg-white rounded-xl border border-slate-200 shadow-sm p-4 items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <span class="text-red-600 font-bold text-sm block">Waktu Pembayaran</span>
                                <p class="text-xs text-red-500">Sesi berakhir otomatis bila timer mencapai 00:00</p>
                            </div>
                        </div>
                        <span id="cooldown-timer"
                            class="font-bold text-red-600 tracking-widest">{{ gmdate('i:s', max(0, $bookingWindowSeconds ?? 0)) }}</span>
                    </div>
                    @endif

                    <!-- Detail Harga Card -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">Detail Pesanan</h3>

                        {{-- Context untuk JS kupon --}}
                        <div id="checkout-data" data-validate-url="{{ route('coupons.validate') }}"
                            data-product-id="{{ (int) $product->id }}" data-unit-price="{{ (int) $unitPrice }}"
                            data-seats="{{ (int) $seats }}" data-is-private="{{ $isSharing ? '0' : '1' }}"
                            data-initial-total="{{ (int) $initialTotal }}"
                            data-initial-discount="{{ (int) $initialDiscount }}">
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="pb-3 mb-3 border-b border-slate-200 space-y-2">
                                <div class="flex justify-between items-center" id="row-order-id"
                                    @unless (isset($subscription)) style="display:none" @endunless>
                                    <span class="text-slate-600">ID Pemesanan</span>
                                    <span class="font-semibold text-slate-900"
                                        id="order-id">{{ $subscription->booking_trx_id ?? '' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600">Nomor WhatsApp</span>
                                    <span class="font-semibold text-slate-900"
                                        id="whatsapp-display">{{ $subscription->phone ?? ($prefill['phone'] ?? '-') }}</span>
                                </div>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-slate-600">Pilihan Paket</span>
                                <span class="font-semibold text-slate-900"
                                    id="selected-package">{{ $packageLabel ?: $product->name }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-slate-600">Durasi</span>
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $durationDisplay }}
                                </span>
                            </div>

                            @if ($isSharing)
                            <div class="flex justify-between items-center" id="row-seats">
                                <span class="text-slate-600">Jumlah Orang</span>
                                <span class="font-semibold text-slate-900"
                                    id="selected-seats">{{ $seats }}</span>
                            </div>
                            @endif

                            <div class="flex justify-between items-center">
                                <span class="text-slate-600">Harga Produk</span>
                                <span class="font-semibold text-slate-900" id="product-price">Rp
                                    {{ number_format($unitPrice, 0, ',', '.') }}</span>
                            </div>

                            @if ($isSharing)
                            <div class="flex justify-between items-center" id="row-base">
                                <span class="text-slate-600">Harga Awal</span>
                                <span class="font-semibold text-slate-900" id="base-price">Rp
                                    {{ number_format($originalFull, 0, ',', '.') }}</span>
                            </div>
                            @endif

                            <div class="flex justify-between items-center" id="row-discount"
                                @if ($initialDiscount> 0) style="display:flex" @else style="display:none" @endif>
                                <span class="text-slate-600">Diskon</span>
                                <span class="font-semibold text-green-600" id="discount-amount">- Rp
                                    {{ number_format($initialDiscount, 0, ',', '.') }}</span>
                            </div>

                            <div class="border-t border-slate-200 pt-3 mt-3">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-slate-900">Total Harga</span>
                                    <span class="text-xl font-bold text-red-600" id="total-price">Rp
                                        {{ number_format($initialTotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        @unless ($subscription)
                        <button id="order-button" type="button"
                            class="hidden sm:block w-full mt-5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3.5 px-6 rounded-xl transition-all duration-200 cursor-pointer hover:shadow-lg">
                            <span id="order-button-spinner" class="hidden mr-2">
                                <svg class="w-4 h-4 animate-spin inline-block text-white" viewBox="0 0 24 24"
                                    fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                            </span>
                            <span id="order-button-text">Bayar Sekarang</span>
                        </button>
                        @endunless
                    </div>

                    <!-- Setelah Pembayaran Berhasil -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="font-semibold text-slate-900 mb-3">Setelah pembayaran berhasil</h3>
                        <ul class="text-sm text-slate-600 space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 mt-0.5">•</span>
                                <span>Email konfirmasi otomatis dikirim ke {{ $prefill['email'] ?? 'email Anda' }}.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 mt-0.5">•</span>
                                <span>Kami akan kirim detail akun ke WhatsApp {{ $subscription->phone ?? ($prefill['phone'] ?? 'kamu') }}.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 mt-0.5">•</span>
                                <span>Kamu bisa melihat detail langganan di menu Profil.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>

        </div>

        @if (($bookingWindowSeconds ?? 0) > 0)
        <!-- Mobile Bottom Bar -->
        <div class="lg:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-slate-200 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
                <div class="rounded-lg border border-slate-200 text-red-600 flex items-center gap-1 p-2 bg-red-50">
                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span id="cooldown-timer-mobile"
                        class="font-bold text-sm">{{ gmdate('i:s', max(0, $bookingWindowSeconds ?? 0)) }}</span>
                </div>
                <button id="order-button-mobile" type="button"
                    @isset($subscription) disabled class="flex-1 bg-slate-400 cursor-not-allowed text-white font-bold py-3 px-5 rounded-xl transition-all duration-200"
                    @else class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-5 rounded-xl transition-all duration-200 cursor-pointer hover:shadow-lg" @endisset>
                    <span id="order-button-mobile-spinner" class="hidden mr-2">
                        <svg class="w-4 h-4 animate-spin inline-block text-white" viewBox="0 0 24 24"
                            fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                            </path>
                        </svg>
                    </span>
                    <span id="order-button-text-mobile">
                        @isset($subscription)
                        Scan QR untuk Bayar
                        @else
                        Bayar Sekarang
                        @endisset
                    </span>
                </button>
            </div>
        </div>
        @endif

    </div>

    @if (($showResumePrompt ?? false) && isset($resumeSubscription) && $resumeSubscription)
    <div id="pending-order-modal"
        class="fixed inset-0 z-[250] hidden flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 animate-scale-in">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 11-0.001 20.001A10 10 0 0112 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-amber-600">Pesanan sebelumnya belum selesai</p>
                    <h3 class="text-xl font-bold text-slate-900">Lanjutkan pembayaran tertunda?</h3>
                </div>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm text-slate-600 space-y-1">
                <div class="flex justify-between"><span class="text-slate-500">Order ID</span><span
                        class="font-semibold text-slate-900">{{ $resumeSubscription->booking_trx_id }}</span>
                </div>
                <div class="flex justify-between"><span class="text-slate-500">Total Tagihan</span><span
                        class="font-semibold text-slate-900">Rp
                        {{ number_format($resumeSubscription->total_amount ?? 0, 0, ',', '.') }}</span></div>
                @if ($resumeSubscription->qris_expires_at)
                <div class="flex justify-between"><span class="text-slate-500">Berlaku sampai</span><span
                        class="font-semibold text-slate-900">{{ $resumeSubscription->qris_expires_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                        WIB</span></div>
                @endif
            </div>
            <p class="text-sm text-slate-600">Kami menemukan transaksi QRIS yang sudah dibuat sebelumnya. Kamu bisa
                melanjutkan pembayaran itu atau memulai pesanan baru (pesanan lama akan dibatalkan).</p>
            <div class="grid gap-3 sm:grid-cols-2">
                <button id="resume-order-btn" data-resume-url="{{ $resumePaymentUrl }}"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-200 text-emerald-700 font-semibold py-3 hover:bg-emerald-50 transition">
                    Lanjutkan Pembayaran
                </button>
                <button id="start-new-order-btn" data-ignore-url="{{ $startNewBookingUrl }}"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 text-white font-semibold py-3 hover:bg-slate-800 transition">
                    Mulai Pesanan Baru
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Loading Overlay -->
    <div id="loading-overlay" style="display: none;"
        class="fixed inset-0 z-[300] bg-slate-900/80 backdrop-blur-sm flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center space-y-4">
            <div class="w-16 h-16 mx-auto">
                <svg class="animate-spin text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900" id="loading-title">Memproses Pembayaran...</h3>
            <p class="text-sm text-slate-600" id="loading-message">Mohon tunggu sebentar</p>
        </div>
    </div>
</main>

<x-footer />

{{-- Include minimal booking-finished modal partial --}}
@includeIf('booking.partials.booking_finished_modal')
@endsection

@push('after-scripts')
<script src="{{ asset('js/whatsapp-number.js') }}"></script>

@php
$midtransIsProd = (bool) config('services.midtrans.is_production', true);
$midtransSnapSrc = $midtransIsProd
? 'https://app.midtrans.com/snap/snap.js'
: 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp
<script src="{{ $midtransSnapSrc }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes scale-in {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.2s ease-out;
    }

    .animate-scale-in {
        animation: scale-in 0.3s ease-out;
    }
</style>

<script>
    // Universal Toast Function
    function showToast(type, title, message, duration = 5000) {
        const colors = {
            success: {
                bg: 'bg-emerald-50',
                border: 'border-emerald-200',
                text: 'text-emerald-700'
            },
            error: {
                bg: 'bg-red-50',
                border: 'border-red-200',
                text: 'text-red-700'
            },
            warning: {
                bg: 'bg-amber-50',
                border: 'border-amber-200',
                text: 'text-amber-700'
            },
            info: {
                bg: 'bg-blue-50',
                border: 'border-blue-200',
                text: 'text-blue-700'
            }
        };

        // Do not reference page-scoped variables here. Resolve DOM elements at call-time if needed.
        const color = colors[type] || colors.info;

        const icons = {
            success: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>',
            error: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>',
            warning: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>',
            info: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        };

        const existingToast = document.getElementById('dynamic-toast-root');
        if (existingToast) existingToast.remove();

        const toastHTML = `
            <div id="dynamic-toast-root" class="fixed top-4 right-4 z-[100] max-w-sm w-[92vw] sm:w-[380px] animate-slide-in cursor-pointer">
                <div class="${color.bg} ${color.border} ${color.text} border shadow-lg rounded-xl px-4 py-3 flex gap-3 items-start">
                    <div class="mt-0.5">${icons[type] || icons.info}</div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold leading-tight">${title}</p>
                        ${message ? `<p class="text-sm leading-snug mt-1">${message}</p>` : ''}
                    </div>
                    <button type="button" onclick="this.closest('#dynamic-toast-root').remove()" class="opacity-60 hover:opacity-100 transition mt-0.5 flex-shrink-0">✕</button>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', toastHTML);

        setTimeout(() => {
            const toast = document.getElementById('dynamic-toast-root');
            if (toast) toast.remove();
        }, duration);
    }

    let isProcessing = false;

    function applyProcessingState(on) {
        try {
            const sideBtn = document.getElementById('order-button');
            const mobileBtn = document.getElementById('order-button-mobile');

            if (on) {
                isProcessing = true;
                if (sideBtn) {
                    sideBtn.disabled = true;
                    sideBtn.style.pointerEvents = 'none';
                    sideBtn.classList.remove('bg-emerald-600');
                    sideBtn.classList.add('bg-slate-400', 'cursor-not-allowed');
                }
                if (mobileBtn) {
                    mobileBtn.disabled = true;
                    mobileBtn.style.pointerEvents = 'none';
                    mobileBtn.classList.remove('bg-emerald-600');
                    mobileBtn.classList.add('bg-slate-400', 'cursor-not-allowed');
                }
            } else {
                isProcessing = false;
                if (sideBtn) {
                    sideBtn.disabled = false;
                    sideBtn.style.pointerEvents = '';
                    sideBtn.classList.remove('bg-slate-400', 'cursor-not-allowed');
                    sideBtn.classList.add('bg-emerald-600');
                }
                if (mobileBtn) {
                    mobileBtn.disabled = false;
                    mobileBtn.style.pointerEvents = '';
                    mobileBtn.classList.remove('bg-slate-400', 'cursor-not-allowed');
                    mobileBtn.classList.add('bg-emerald-600');
                }
            }
        } catch (e) {
            console.error('applyProcessingState error', e);
        }
    }

    // Loading Overlay Functions
    function showLoading(title = 'Memproses...', message = 'Mohon tunggu sebentar') {
        const overlay = document.getElementById('loading-overlay');
        const titleEl = document.getElementById('loading-title');
        const messageEl = document.getElementById('loading-message');
        if (overlay) {
            if (titleEl) titleEl.textContent = title;
            if (messageEl) messageEl.textContent = message;
            overlay.style.display = 'flex';
        }
    }

    function hideLoading() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) overlay.style.display = 'none';
    }

    // Modal untuk kupon berhasil
    function showCouponSuccessModal(couponCode, discount, options = {}) {
        const {
            onClose
        } = options || {};
        const existingModal = document.getElementById('coupon-success-modal');
        if (existingModal) existingModal.remove();

        const modalHTML = `
            <div id="coupon-success-modal" class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-black/50 animate-fade-in">
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 animate-scale-in">
                    <div class="flex flex-col items-center text-center space-y-3">
                        <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Kupon Berhasil Diterapkan!</h3>
                        <div class="space-y-2">
                            <p class="text-slate-600">Kode kupon <span class="font-bold text-emerald-600">${couponCode}</span> berhasil diterapkan</p>
                            <p class="text-2xl font-bold text-emerald-600">${discount}</p>
                            <p class="text-sm text-slate-500">Diskon telah dipotong dari total harga</p>
                        </div>
                    </div>
                    <button id="coupon-success-ok-btn"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200">
                        Oke, Mengerti
                    </button>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);

        const okBtn = document.getElementById('coupon-success-ok-btn');
        if (okBtn) {
            okBtn.addEventListener('click', function() {
                const modal = document.getElementById('coupon-success-modal');
                if (modal) modal.remove();
                if (typeof onClose === 'function') {
                    onClose();
                }
            });
        }
    }
</script>

<script>
    // Modal untuk kupon tidak ditemukan / gagal
    function showCouponNotFoundModal(couponCode, message) {
        const existing = document.getElementById('coupon-notfound-modal');
        if (existing) existing.remove();

        const modalHTML = `
            <div id="coupon-notfound-modal" class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-black/50 animate-fade-in">
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 animate-scale-in">
                    <div class="flex flex-col items-center text-center space-y-3">
                        <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Kupon Tidak Ditemukan</h3>
                        <div class="space-y-2">
                            <p class="text-slate-600">Kode kupon <span class="font-bold text-red-600">${couponCode}</span> tidak dapat diterapkan.</p>
                            <p class="text-sm text-slate-500">${message}</p>
                        </div>
                    </div>
                    <button id="coupon-notfound-ok-btn"
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200">
                        Oke
                    </button>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
        const okBtn = document.getElementById('coupon-notfound-ok-btn');
        if (okBtn) {
            okBtn.addEventListener('click', function() {
                const modal = document.getElementById('coupon-notfound-modal');
                if (modal) modal.remove();
            });
        }
    }

    /**
     * Payment poller utility
     * - holder: DOM element that contains data-status-url, data-exp, data-is-paid, data-booking-trx-id
     * - options: { statusElId, onPaid (fn), maxInterval }
     * Returns { stop(), checkNow() }
     */
    function startPaymentPoller(holder, options = {}) {
        if (!holder) return null;
        // prevent duplicate pollers on same element
        if (holder.__paymentPoller) return holder.__paymentPoller;

        const statusElId = options.statusElId || 'payment-status';
        const statusEl = document.getElementById(statusElId) || null;
        const onPaid = typeof options.onPaid === 'function' ? options.onPaid : (redirect) => {
            // Prefer showing celebratory modal if available, with a 5s countdown.
            if (typeof window.showBookingFinishedModal === 'function') {
                try {
                    const url = redirect || (holder.getAttribute('data-booking-trx-id') ? window.location.href :
                        '');
                    window.showBookingFinishedModal(url, 5);
                    return;
                } catch (e) {
                    console.error('showBookingFinishedModal error', e);
                }
            }
            if (redirect) return window.location.href = redirect;
            // fallback: reload
            window.location.reload();
        };

        const badgeStyles = {
            success: ['bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-200'],
            pending: ['bg-amber-50', 'text-amber-700', 'border', 'border-amber-200'],
            checking: ['bg-slate-100', 'text-slate-700', 'border', 'border-slate-200'],
            expired: ['bg-red-50', 'text-red-700', 'border', 'border-red-200'],
            failed: ['bg-red-50', 'text-red-700', 'border', 'border-red-200'],
            error: ['bg-slate-100', 'text-slate-700', 'border', 'border-slate-200'],
            default: ['bg-slate-100', 'text-slate-700', 'border', 'border-slate-200']
        };
        const removableBadgeClasses = Array.from(new Set(Object.values(badgeStyles).flat()));

        function updateStatusBadge(state, label, opts = {}) {
            if (!statusEl) return;
            const key = badgeStyles[state] ? state : 'default';
            removableBadgeClasses.forEach(cls => statusEl.classList.remove(cls));
            badgeStyles[key].forEach(cls => statusEl.classList.add(cls));
            if (typeof label === 'string') statusEl.textContent = label;
            statusEl.dataset.state = key;
            statusEl.classList.toggle('animate-pulse', !!opts.pulse);
        }

        const getStatusUrl = () => holder.getAttribute('data-status-url') || holder.dataset.statusUrl || '';
        const getExpiry = () => parseInt(holder.getAttribute('data-exp') || holder.dataset.exp || '0', 10) || 0;
        const getIsPaid = () => (holder.getAttribute('data-is-paid') || holder.dataset.isPaid || '0') === '1';

        let pollTimer = null;
        const minInterval = options.minInterval || 800;
        let interval = Math.max(minInterval, options.initialInterval || 1000);
        const maxInterval = options.maxInterval || 10000;
        let stopped = false;
        let consecutiveFails = 0;
        const maxConsecutiveFails = 6; // after multiple errors, back off

        async function checkOnce(showLoading = false) {
            const url = getStatusUrl();
            if (!url) return;

            try {
                if (showLoading) updateStatusBadge('checking', 'Memeriksa status...', {
                    pulse: true
                });

                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    cache: 'no-store'
                });
                if (!res.ok) {
                    consecutiveFails++;
                    if (consecutiveFails >= maxConsecutiveFails) {
                        // progressively increase interval
                        interval = Math.min(maxInterval, interval * 2);
                    }
                    updateStatusBadge('error', 'Gagal memeriksa status');
                    return;
                }

                const data = await res.json();
                consecutiveFails = 0; // reset on success
                holder.setAttribute('data-is-paid', data?.isPaid ? '1' : '0');

                // If payment succeeded
                if (data && data.isPaid) {
                    updateStatusBadge('success', data.status_message || data.message || 'Pembayaran diterima');
                    holder.setAttribute('data-is-paid', '1');
                    stop();
                    // call onPaid handler (server may provide redirect)
                    if (data.redirect) return onPaid(data.redirect);
                    return onPaid();
                }

                // If server reports explicit failure or expired
                if (data && (data.status === 'expired' || data.status === 'failed')) {
                    const failState = data.status === 'failed' ? 'failed' : 'expired';
                    updateStatusBadge(failState, data.message || (failState === 'failed' ? 'Transaksi gagal' :
                        'Kode QR kadaluarsa'));
                    holder.setAttribute('data-is-paid', '0');
                    stop();
                    return;
                }

                // Not paid yet: update status message if provided
                if (data && typeof data === 'object') {
                    const msg = data.status_message || data.message || data.statusText || 'Menunggu pembayaran';
                    updateStatusBadge('pending', msg, {
                        pulse: true
                    });
                }

                // Stop if expired according to holder data
                const exp = getExpiry();
                if (exp && Math.floor(Date.now() / 1000) > exp) {
                    updateStatusBadge('expired', 'Kode QR kadaluarsa');
                    holder.setAttribute('data-is-paid', '0');
                    stop();
                    return;
                }

            } catch (err) {
                console.error('startPaymentPoller checkOnce error', err);
                consecutiveFails++;
                if (consecutiveFails >= maxConsecutiveFails) interval = Math.min(maxInterval, interval * 2);
                updateStatusBadge('error', 'Gagal memeriksa status');
            }
        }

        // Use recursive setTimeout to avoid overlapping intervals and to allow
        // dynamic backoff without spawning nested timers.
        function scheduleNext() {
            if (stopped) return;
            if (pollTimer) {
                clearTimeout(pollTimer);
                pollTimer = null;
            }

            pollTimer = setTimeout(async () => {
                // do not continue if paid or expired
                if (getIsPaid()) {
                    stop();
                    return;
                }
                const exp = getExpiry();
                if (exp && Math.floor(Date.now() / 1000) > exp) {
                    updateStatusBadge('expired', 'Kode QR kadaluarsa');
                    holder.setAttribute('data-is-paid', '0');
                    stop();
                    return;
                }

                await checkOnce(false);
                if (stopped) return;

                // gentle backoff: increase interval slowly up to maxInterval
                interval = Math.min(maxInterval, Math.max(minInterval, Math.floor(interval * 1.1)));

                // schedule next poll
                scheduleNext();
            }, interval);
        }

        function stop() {
            stopped = true;
            if (pollTimer) {
                clearTimeout(pollTimer);
                pollTimer = null;
            }
            // remove reference
            try {
                delete holder.__paymentPoller;
            } catch (e) {
                holder.__paymentPoller = null;
            }
        }

        // public API
        const api = {
            stop,
            async checkNow() {
                if (stopped) return;
                if (pollTimer) {
                    clearTimeout(pollTimer);
                    pollTimer = null;
                }
                interval = minInterval;
                await checkOnce(true);
                if (!stopped) scheduleNext();
            }
        };

        // store reference
        holder.__paymentPoller = api;

        // run initial check and start schedule
        checkOnce(false).then(() => {
            if (!stopped) scheduleNext();
        });
        return api;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('checkout-form');
        const hiddenMethod = document.getElementById('payment_method');
        const sideButton = document.getElementById('order-button');
        const sideBtnText = document.getElementById('order-button-text');
        const mobileButton = document.getElementById('order-button-mobile');
        const mobileBtnText = document.getElementById('order-button-text-mobile');
        const timerDesktop = document.getElementById('cooldown-timer');
        const timerMobile = document.getElementById('cooldown-timer-mobile');
        const orderIdRow = document.getElementById('row-order-id');
        const orderIdValue = document.getElementById('order-id');
        const whatsappDisplay = document.getElementById('whatsapp-display');

        function updateOrderIdDisplay(trxId) {
            if (!orderIdRow || !orderIdValue || !trxId) return;
            orderIdValue.textContent = trxId;
            orderIdRow.style.display = 'flex';
        }

        function updateWhatsappDisplay(value) {
            if (!whatsappDisplay) return;
            const cleaned = (value || '').trim();
            whatsappDisplay.textContent = cleaned.length ? cleaned : '-';
        }

        const DEFAULT_METHOD = 'qris';
        if (hiddenMethod && !hiddenMethod.value) {
            hiddenMethod.value = DEFAULT_METHOD;
        }

        const countdownMeta = document.getElementById('booking-timer-meta');
        const COOLDOWN_SECONDS = parseInt(countdownMeta?.dataset.remainingSeconds || '0', 10);
        let remaining = COOLDOWN_SECONDS;
        let timerId = null;
        const redirectUrl = countdownMeta?.dataset.redirectUrl ||
            "{{ route('front.details', $product->slug) }}";

        const fmt = (s) => {
            const m = Math.floor(s / 60),
                r = s % 60;
            return `${m<10?'0'+m:m}:${r<10?'0'+r:r}`;
        };

        function setBtnState(enabled, labelOn = 'Bayar Sekarang', labelOff = 'Pilih Metode Pembayaran') {
            const buttons = [sideButton, mobileButton];
            const labels = [sideBtnText, mobileBtnText];
            buttons.forEach(btn => {
                if (btn) {
                    btn.disabled = !enabled;
                    btn.style.pointerEvents = enabled ? '' : 'none';
                    if (!enabled) {
                        btn.classList.add('cursor-not-allowed');
                    } else {
                        btn.classList.remove('cursor-not-allowed');
                    }
                }
            });
            labels.forEach(lbl => {
                if (lbl) lbl.textContent = enabled ? labelOn : labelOff;
            });
        }

        // Attach initial QR image error handler (if image exists on page)
        (function attachInitialQrisHandlers() {
            const initialQris = document.getElementById('qris-image');
            if (!initialQris) return;
            initialQris.onload = function() {
                const fb = document.getElementById('qris-fallback');
                if (fb) fb.style.display = 'none';
                initialQris.style.display = '';
            };
            initialQris.onerror = function() {
                initialQris.style.display = 'none';
                const fb = document.getElementById('qris-fallback');
                if (fb) {
                    fb.style.display = 'flex';
                    const link = document.getElementById('qris-link');
                    if (link) link.href = initialQris.src || link.href;
                }
            };
        })();

        function refreshButtons() {
            const hasMethod = (hiddenMethod?.value || '').length > 0;
            const timeOk = remaining > 0;
            setBtnState(hasMethod && timeOk, 'Bayar Sekarang', hasMethod ? 'Waktu Habis' :
                'Pilih Metode Pembayaran');
        }

        function updateTimerUI() {
            const text = fmt(remaining);
            if (timerDesktop) timerDesktop.textContent = text;
            if (timerMobile) timerMobile.textContent = text;

            if (remaining <= 0) {
                clearInterval(timerId);
                setBtnState(false, 'Bayar Sekarang', 'Waktu Habis');
                // Tampilkan toast warning sebelum redirect
                showToast('warning', 'Waktu Pembayaran Habis', 'Sesi pembayaran kamu sudah berakhir. Silakan ulangi pemesanan.');
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 2000);
            }
        }

        if (COOLDOWN_SECONDS > 0) {
            timerId = setInterval(() => {
                remaining = Math.max(0, remaining - 1);
                updateTimerUI();
            }, 1000);
            updateTimerUI();
        } else {
            if (timerDesktop) timerDesktop.textContent = '00:00';
            if (timerMobile) timerMobile.textContent = '00:00';
        }

        async function handlePayClick(e) {
            e.preventDefault();

            const target = e.currentTarget;

            // Jika tombol disabled (mis. QRIS sudah ada), jangan kirim form lagi
            if (target && target.disabled) {
                showToast('info', 'QR Code Sudah Dibuat',
                    'Silakan scan QR Code di atas untuk melanjutkan pembayaran.');
                return;
            }

            // Validate Full Name
            const nameInput = document.getElementById('fullname');
            const nameValue = (nameInput?.value || '').trim();
            if (!nameValue) {
                showToast('warning', 'Nama Lengkap diperlukan',
                    'Silakan masukkan nama lengkap Anda terlebih dahulu.');
                nameInput?.focus();
                nameInput?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                nameInput?.classList.add('border-red-500', 'ring-2', 'ring-red-500/20');
                setTimeout(() => {
                    nameInput?.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20');
                }, 3000);
                return;
            }

            // Validate Phone Number
            const phoneInput = document.getElementById('phone-number');
            const phoneValue = (phoneInput?.value || '').trim();
            if (!phoneValue) {
                showToast('warning', 'Nomor WhatsApp diperlukan',
                    'Silakan masukkan nomor WhatsApp Anda terlebih dahulu.');
                phoneInput?.focus();
                phoneInput?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                phoneInput?.classList.add('border-red-500', 'ring-2', 'ring-red-500/20');
                setTimeout(() => {
                    phoneInput?.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20');
                }, 3000);
                return;
            }

            updateWhatsappDisplay(phoneValue);

            // Validate Email
            const emailInput = document.getElementById('email');
            const emailValue = (emailInput?.value || '').trim();
            if (!emailValue) {
                showToast('warning', 'Email diperlukan',
                    'Silakan masukkan alamat email Anda terlebih dahulu.');
                emailInput?.focus();
                emailInput?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                emailInput?.classList.add('border-red-500', 'ring-2', 'ring-red-500/20');
                setTimeout(() => {
                    emailInput?.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20');
                }, 3000);
                return;
            }

            // Validate Email Format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailValue)) {
                showToast('error', 'Format Email tidak valid',
                    'Silakan masukkan alamat email yang valid (contoh: nama@email.com).');
                emailInput?.focus();
                emailInput?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                emailInput?.classList.add('border-red-500', 'ring-2', 'ring-red-500/20');
                setTimeout(() => {
                    emailInput?.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20');
                }, 3000);
                return;
            }

            // Validate Payment Method
            if (!hiddenMethod.value) {
                showToast('warning', 'Metode pembayaran diperlukan',
                    'Silakan pilih metode pembayaran terlebih dahulu.');
                document.getElementById('payment_method')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                return;
            }

            // Check timer
            if (remaining <= 0) {
                showToast('error', 'Waktu habis',
                    'Waktu pembayaran telah habis. Anda akan dialihkan ke halaman produk.');
                return;
            }

            // All validations passed. Instead of submitting the form and reloading
            // the page, create the pending subscription / QR via AJAX and update
            // the QR + pricing in-place. This avoids a full page refresh which
            // previously caused the price/details panel to re-render without
            // showing the newly-applied discount.
            showLoading('Memproses Pembayaran...', 'Sedang membuat QR Code pembayaran Anda');

            // Make sure coupon code is included in form data
            const appliedCoupon = document.getElementById('applied_coupon_code');
            const couponInput = document.getElementById('coupon-input');
            if (appliedCoupon && couponInput && couponInput.value) {
                appliedCoupon.value = couponInput.value;
            }

            // Perform AJAX POST to create QR (bookingStore supports AJAX via ajax_request)
            async function createQrisAjax() {
                try {
                    const formEl = document.getElementById('checkout-form');
                    const fd = new FormData(formEl);
                    fd.set('ajax_request', '1');

                    const resp = await fetch(formEl.action, {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        cache: 'no-store'
                    });

                    let json = null;
                    try {
                        json = await resp.json();
                    } catch (parseErr) {
                        // no-op; handled below
                    }

                    // Handle non-2xx without throwing generic errors
                    if (!resp.ok) {
                        hideLoading();
                        const msg = (json && json.message) ? json.message : ('Terjadi kesalahan (HTTP ' + resp.status + ').');
                        showToast('error', 'Gagal membuat QR Code', msg);
                        return null;
                    }

                    // Handle app-level errors (ok=false)
                    if (!json || !json.ok) {
                        hideLoading();
                        const msg = (json && json.message) ? json.message : 'Gagal membuat transaksi pembayaran. Silakan coba lagi.';
                        showToast('error', 'Gagal membuat QR Code', msg);
                        return null;
                    }

                    if (!json.subscription) {
                        throw new Error('Invalid JSON from server');
                    }

                    const snapToken = json.snap_token || '';
                    const isSnap = !!snapToken;

                    // Update QR image and payment meta data. If the page did not include
                    // a QR area initially, inject the required markup into `qris-root`.
                    const qrisImage = document.getElementById('qris-image');
                    const paymentData = document.getElementById('payment-data');
                    const discEl = document.getElementById('discount-amount');
                    const totalEl = document.getElementById('total-price');
                    const rowDiscount = document.getElementById('row-discount');

                    const newUrl = json.subscription.qris_url || '';

                    if (isSnap) {
                        // Ensure payment-data exists for polling even when we don't render QR image.
                        if (!paymentData) {
                            const root = document.getElementById('qris-root');
                            if (root) {
                                root.innerHTML = `
    <div class="mx-auto w-full max-w-[16rem] aspect-square rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border-2 border-dashed border-slate-300 flex flex-col items-center justify-center p-4 space-y-2 text-center">
        <p class="text-sm font-semibold text-slate-700">Pembayaran dibuka via Midtrans</p>
        <p class="text-[10px] sm:text-xs text-slate-500 leading-relaxed">Selesaikan pembayaran di popup, lalu status akan ter-update otomatis.</p>
    </div>
    <div class="flex flex-wrap justify-center gap-3 mt-4">
        <button id="btn-refresh" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-medium hover:border-emerald-300 hover:text-emerald-700 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4v6h6M20 20v-6h-6M5 15a7 7 0 0012 3M19 9a7 7 0 00-12-3" /></svg>
            Cek Status Pembayaran
        </button>
    </div>
    <p class="text-xs text-slate-500 text-center mt-2">Status dicek otomatis setiap detik.</p>
    <div id="payment-data" data-status-url="${json.subscription.status_url || ''}" data-is-paid="${json.subscription.is_paid ? '1' : '0'}" data-exp="${json.subscription.qris_expires_at || ''}" data-booking-trx-id="${json.subscription.booking_trx_id || ''}"></div>
`;
                            }
                        }
                    }

                    if (!isSnap && qrisImage) {
                        qrisImage.onload = function() {
                            const fb = document.getElementById('qris-fallback');
                            if (fb) fb.style.display = 'none';
                            qrisImage.style.display = '';
                        };
                        qrisImage.onerror = function() {
                            qrisImage.style.display = 'none';
                            const fb = document.getElementById('qris-fallback');
                            if (fb) {
                                fb.style.display = 'flex';
                                const link = document.getElementById('qris-link');
                                if (link) link.href = newUrl;
                            }
                        };
                        qrisImage.src = newUrl;
                    } else if (!isSnap) {
                        // Inject markup into qris-root (placeholder area)
                        const root = document.getElementById('qris-root');
                        if (root) {
                            root.innerHTML = `
    <div class="mx-auto w-full max-w-[16rem] aspect-square rounded-2xl bg-white p-1 shadow-sm relative">
        <img id="qris-image" src="${newUrl}" alt="QRIS" class="w-full h-full object-contain rounded-lg">
        
        <div id="qris-fallback" style="display:none" class="absolute inset-0 w-full h-full rounded-lg flex flex-col items-center justify-center text-sm text-slate-600 bg-slate-100">
            <p class="text-sm mb-2">Gagal memuat QR.</p>
             <div class="flex gap-2">
                <a id="qris-link" href="${newUrl}" target="_blank" class="px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs">Buka</a>
                <a href="${newUrl}" download="qris-${json.subscription.booking_trx_id || ''}.png" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-800 text-xs">Unduh</a>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap justify-center gap-3 mt-4">
        <button id="btn-refresh" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-medium hover:border-emerald-300 hover:text-emerald-700 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4v6h6M20 20v-6h-6M5 15a7 7 0 0012 3M19 9a7 7 0 00-12-3" /></svg>
            Cek Status Pembayaran
        </button>
        <a id="btn-download-qris" href="${newUrl}" download="qris-${json.subscription.booking_trx_id || ''}.png" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Unduh QR</a>
    </div>
    <p class="text-xs text-slate-500 text-center mt-2">Status dicek otomatis setiap detik.</p>
    <div id="payment-data" data-status-url="${json.subscription.status_url || ''}" data-is-paid="${json.subscription.is_paid ? '1' : '0'}" data-exp="${json.subscription.qris_expires_at || ''}" data-booking-trx-id="${json.subscription.booking_trx_id || ''}"></div>
`;

                            // Attach a minimal poller and refresh handler to the injected elements
                            const injectedPaymentData = document.getElementById('payment-data');
                            const injectedRefresh = document.getElementById('btn-refresh');
                            const injectedImage = document.getElementById('qris-image');

                            if (injectedImage) {
                                injectedImage.onerror = function() {
                                    injectedImage.style.display = 'none';
                                    const fb = document.getElementById('qris-fallback');
                                    if (fb) fb.style.display = 'flex';
                                };
                            }

                            if (injectedPaymentData) {
                                // Use shared poller utility to avoid aggressive duplicate polling
                                // and to manage backoff/stop conditions.
                                try {
                                    // If poller already exists on this element, reuse it
                                    if (!injectedPaymentData.__paymentPoller) {
                                        startPaymentPoller(injectedPaymentData, {
                                            statusElId: 'payment-status'
                                        });
                                    }

                                    if (injectedRefresh) {
                                        injectedRefresh.addEventListener('click', (ev) => {
                                            ev.preventDefault();
                                            injectedPaymentData.__paymentPoller?.checkNow?.();
                                        });
                                    }
                                } catch (e) {
                                    console.error('attach poller error', e);
                                }
                            }
                        }
                    }

                    if (paymentData) {
                        paymentData.setAttribute('data-status-url', json.subscription.status_url || '');
                        paymentData.setAttribute('data-is-paid', json.subscription.is_paid ? '1' : '0');
                        if (json.subscription.qris_expires_at) paymentData.setAttribute('data-exp', json
                            .subscription.qris_expires_at);
                        if (json.subscription.booking_trx_id) paymentData.setAttribute(
                            'data-booking-trx-id', json.subscription.booking_trx_id);
                    }

                    updateOrderIdDisplay(json.subscription.booking_trx_id);
                    updateWhatsappDisplay(json.subscription.phone || phoneValue);

                    // Update pricing UI if provided
                    const newDisc = parseInt(json.pricing?.discount_amount || 0, 10);
                    const checkoutCtx = document.getElementById('checkout-data');
                    const initialTotal = parseInt(checkoutCtx?.dataset.initialTotal || '0', 10);
                    const newTotal = parseInt(json.pricing?.total || String(initialTotal), 10);
                    if (rowDiscount && discEl && totalEl) {
                        if (newDisc > 0) {
                            rowDiscount.style.display = '';
                            discEl.textContent = '- ' + (new Intl.NumberFormat('id-ID').format(
                                newDisc));
                        } else {
                            rowDiscount.style.display = 'none';
                        }
                        totalEl.textContent = 'Rp ' + (new Intl.NumberFormat('id-ID').format(newTotal));
                    }

                    // Disable pay buttons since QR is now created
                    try {
                        if (sideButton) {
                            sideButton.disabled = true;
                            sideButton.style.pointerEvents = 'none';
                            sideButton.classList.remove('bg-emerald-600');
                            sideButton.classList.add('bg-slate-400', 'cursor-not-allowed');
                        }
                        if (mobileButton) {
                            mobileButton.disabled = true;
                            mobileButton.style.pointerEvents = 'none';
                            mobileButton.classList.remove('bg-emerald-600');
                            mobileButton.classList.add('bg-slate-400', 'cursor-not-allowed');
                        }
                    } catch (e) {}

                    hideLoading();

                    if (isSnap) {
                        if (!window.snap || typeof window.snap.pay !== 'function') {
                            showToast('error', 'Midtrans Snap belum siap', 'Coba refresh halaman lalu ulangi.');
                            return null;
                        }

                        showToast('success', 'Pembayaran dimulai', 'Silakan selesaikan pembayaran di popup Midtrans.');
                        window.snap.pay(snapToken, {
                            onSuccess: function() {
                                try {
                                    document.getElementById('payment-data')?.__paymentPoller?.checkNow?.();
                                } catch (e) {}
                            },
                            onPending: function() {
                                try {
                                    document.getElementById('payment-data')?.__paymentPoller?.checkNow?.();
                                } catch (e) {}
                            },
                            onError: function(result) {
                                console.error('snap.pay onError', result);
                                showToast('error', 'Pembayaran gagal', result?.status_message || 'Silakan coba lagi.');
                            },
                            onClose: function() {
                                try {
                                    document.getElementById('payment-data')?.__paymentPoller?.checkNow?.();
                                } catch (e) {}
                            }
                        });
                    } else {
                        showToast('success', 'QR Code dibuat',
                            'Silakan scan QR di atas untuk menyelesaikan pembayaran.');
                    }

                    return json;
                } catch (err) {
                    console.error('createQrisAjax error', err);
                    hideLoading();
                    showToast('error', 'Gagal membuat QR Code',
                        (err && err.message) ? err.message : 'Terjadi kesalahan.');

                    // Fallback: submit the original form to let server handle creation.
                    try {
                        const f = document.getElementById('checkout-form');
                        if (f) {
                            // ensure applied coupon field is set
                            const appliedCoupon = document.getElementById('applied_coupon_code');
                            const couponInput = document.getElementById('coupon-input');
                            if (appliedCoupon && couponInput && couponInput.value) appliedCoupon.value =
                                couponInput.value;
                            f.submit();
                            return null; // bail out
                        }
                    } catch (submitErr) {
                        console.error('Fallback submit failed', submitErr);
                    }

                    return null;
                }
            }

            await createQrisAjax();
        }

        sideButton?.addEventListener('click', handlePayClick);
        mobileButton?.addEventListener('click', handlePayClick);

        const phoneInput = document.getElementById('phone-number');
        phoneInput?.addEventListener('input', () => {
            refreshButtons();
            updateWhatsappDisplay(phoneInput.value);
        });

        refreshButtons();

        (function initResumeModal() {
            const modal = document.getElementById('pending-order-modal');
            if (!modal) return;
            modal.classList.remove('hidden');

            const resumeBtn = document.getElementById('resume-order-btn');
            const restartBtn = document.getElementById('start-new-order-btn');

            resumeBtn?.addEventListener('click', () => {
                const target = resumeBtn.dataset.resumeUrl;
                if (target) window.location.href = target;
            });

            restartBtn?.addEventListener('click', () => {
                if (restartBtn.disabled) return;
                restartBtn.disabled = true;
                restartBtn.classList.add('opacity-60');
                const target = restartBtn.dataset.ignoreUrl;
                if (target) window.location.href = target;
            });
        })();
    });
</script>

{{-- AJAX Kupon --}}
<script>
    // Autosave booking form to localStorage to prevent data loss if user navigates away
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const productId = '{{ (int) $product->id }}';
            const storageKey = `booking_form_${productId}`;
            const fields = ['fullname', 'phone-number', 'email'];

            function saveDraft() {
                const payload = {};
                fields.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) payload[id] = el.value || '';
                });
                localStorage.setItem(storageKey, JSON.stringify(payload));
            }

            function restoreDraft() {
                const raw = localStorage.getItem(storageKey);
                if (!raw) return;
                try {
                    const payload = JSON.parse(raw);
                    fields.forEach(id => {
                        const el = document.getElementById(id);
                        if (el && (!el.value || el.value.trim() === '')) {
                            el.value = payload[id] || '';
                        }
                    });
                } catch (e) {
                    console.error('restoreDraft parse failed', e);
                }
            }

            fields.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.addEventListener('input', saveDraft);
            });

            // clear draft on successful submit
            const form = document.getElementById('checkout-form');
            if (form) {
                form.addEventListener('submit', function() {
                    try {
                        localStorage.removeItem(storageKey);
                    } catch (e) {}
                });
            }

            restoreDraft();
        } catch (e) {
            console.error('autosave init failed', e);
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('checkout-data');
        if (!ctx) return;

        const VALIDATE_URL = ctx.dataset.validateUrl;
        const PRODUCT_ID = parseInt(ctx.dataset.productId || '0', 10);
        const UNIT_PRICE = parseInt(ctx.dataset.unitPrice || '0', 10);
        const SEATS = parseInt(ctx.dataset.seats || '1', 10);
        const IS_PRIVATE = (ctx.dataset.isPrivate || '0') === '1';

        const couponInput = document.getElementById('coupon-input');
        const applyBtn = document.getElementById('apply-coupon-btn');
        const feedbackEl = document.getElementById('coupon-feedback');
        const rowDiscount = document.getElementById('row-discount');
        const discAmountEl = document.getElementById('discount-amount');
        const totalEl = document.getElementById('total-price');
        const qrisImage = document.getElementById('qris-image');
        const paymentData = document.getElementById('payment-data');

        const nf = new Intl.NumberFormat('id-ID');
        const rp = n => 'Rp ' + nf.format(Number.isFinite(n) ? n : 0);

        function render(disc, total) {
            if (rowDiscount) {
                if (disc > 0) {
                    rowDiscount.style.display = '';
                    if (discAmountEl) {
                        discAmountEl.textContent = '- ' + rp(disc);
                    }
                } else {
                    rowDiscount.style.display = 'none';
                }
            }
            if (totalEl) {
                totalEl.textContent = rp(total);
            }
        }

        const INITIAL_DISCOUNT = parseInt(ctx.dataset.initialDiscount || '0', 10);
        const INITIAL_TOTAL = parseInt(ctx.dataset.initialTotal || ctx.dataset.unitPrice || '0', 10);
        render(INITIAL_DISCOUNT, INITIAL_TOTAL);

        let isApplying = false; // Flag to prevent double-apply

        // Server-side discount is rendered in the HTML; no JS init required here.

        async function applyCoupon() {
            const code = (couponInput.value || '').trim();
            if (!code) {
                render(0, UNIT_PRICE);
                if (feedbackEl) feedbackEl.textContent = '';
                return;
            }

            // Prevent multiple simultaneous calls
            if (isApplying) {
                return;
            }

            isApplying = true;
            applyBtn.disabled = true;
            applyBtn.classList.add('opacity-70');

            try {
                const res = await fetch(VALIDATE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        code,
                        product_id: PRODUCT_ID,
                        subtotal: UNIT_PRICE,
                    }),
                });
                const data = await res.json();

                if (res.ok && data.ok) {
                    const disc = parseInt(data.pricing?.discount || 0, 10);
                    const total = parseInt(data.pricing?.total || UNIT_PRICE, 10);
                    render(disc, total);

                    if (feedbackEl) {
                        const couponCode = data.coupon?.code || code;
                        const targetNames = Array.isArray(data.coupon?.products) ?
                            data.coupon.products.map(p => p?.name).filter(Boolean) : [];
                        const scopeLabel = data.coupon?.is_global ?
                            'Berlaku untuk semua produk.' :
                            (targetNames.length ?
                                `Berlaku untuk: ${targetNames.join(', ')}.` :
                                'Berlaku untuk produk yang ditentukan.');

                        feedbackEl.innerHTML =
                            `Kupon <b>${couponCode}</b> diterapkan. Diskon ${rp(disc)}.<br><span class="text-[10px] text-slate-500">${scopeLabel}</span>`;
                        feedbackEl.className = 'text-xs text-emerald-600 font-medium space-y-0.5';
                    }
                    couponInput.value = data.coupon?.code || code;
                    const hidden = document.getElementById('applied_coupon_code');
                    if (hidden) hidden.value = couponInput.value;

                    // Jika QRIS sudah ada, tampilkan modal dan setelah "Mengerti" baru refresh QR secara partial
                    if (qrisImage) {
                        showCouponSuccessModal(data.coupon?.code || code, rp(disc), {
                            onClose: () => {
                                regenerateQrisWithCoupon(data.coupon?.code || code);
                            }
                        });
                    } else {
                        // Jika belum ada QR, cukup tampilkan modal info biasa
                        showCouponSuccessModal(data.coupon?.code || code, rp(disc));
                    }

                } else {
                    render(0, UNIT_PRICE);

                    // Show error toast with specific message
                    const errorMsg = data?.message || 'Kupon tidak valid atau sudah tidak berlaku.';
                    showToast('error', 'Kupon tidak dapat diterapkan', errorMsg);

                    if (feedbackEl) {
                        feedbackEl.textContent = errorMsg;
                        feedbackEl.className = 'text-xs text-red-600 font-medium';
                    }

                    // Ensure any previously applied coupon is cleared so state is not stuck
                    const hidden = document.getElementById('applied_coupon_code');
                    if (hidden) hidden.value = '';

                    // Show a modal to inform the user (similar to success modal but for errors)
                    showCouponNotFoundModal(code, errorMsg);
                }
            } catch (e) {
                render(0, UNIT_PRICE);
                showToast('error', 'Gagal memeriksa kupon',
                    'Terjadi kesalahan koneksi. Silakan coba lagi.');
                if (feedbackEl) {
                    feedbackEl.textContent = 'Gagal memeriksa kupon.';
                    feedbackEl.className = 'text-xs text-red-600 font-medium';
                }
                // Clear any applied coupon on network error as well
                const hiddenErr = document.getElementById('applied_coupon_code');
                if (hiddenErr) hiddenErr.value = '';
            } finally {
                applyBtn.disabled = false;
                applyBtn.classList.remove('opacity-70');
                // Allow subsequent attempts
                isApplying = false;
            }
        }

        applyBtn?.addEventListener('click', e => {
            e.preventDefault();
            applyCoupon();
        });
        couponInput?.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyCoupon();
            }
        });

        // Function to regenerate QRIS with new coupon (via AJAX, partial update only)
        async function regenerateQrisWithCoupon(couponCode) {
            if (!qrisImage) return;

            showLoading('Memperbarui QR Code...', 'Sedang membuat QR Code dengan harga diskon baru');

            try {
                const formEl = document.getElementById('checkout-form');
                const formData = new FormData(formEl);
                formData.set('applied_coupon_code', couponCode);
                formData.set('ajax_request', '1');

                const response = await fetch(formEl.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Response not OK');
                }

                const json = await response.json();
                if (!json.ok || !json.subscription) {
                    throw new Error('Invalid JSON');
                }

                // Update QR image and payment meta data
                if (qrisImage) {
                    const newUrl = json.subscription.qris_url || qrisImage.src;
                    qrisImage.onload = function() {
                        const fb = document.getElementById('qris-fallback');
                        if (fb) fb.style.display = 'none';
                        qrisImage.style.display = '';
                    };
                    qrisImage.onerror = function() {
                        qrisImage.style.display = 'none';
                        const fb = document.getElementById('qris-fallback');
                        if (fb) {
                            fb.style.display = 'flex';
                            const link = document.getElementById('qris-link');
                            if (link) link.href = newUrl;
                        }
                    };
                    qrisImage.src = newUrl;
                }

                if (paymentData) {
                    paymentData.setAttribute('data-status-url', json.subscription.status_url || '');
                    paymentData.setAttribute('data-is-paid', json.subscription.is_paid ? '1' : '0');
                    if (json.subscription.qris_expires_at) {
                        paymentData.setAttribute('data-exp', json.subscription.qris_expires_at);
                    }
                    // Ensure booking trx id is kept so client can redirect if needed
                    if (json.subscription.booking_trx_id) {
                        paymentData.setAttribute('data-booking-trx-id', json.subscription.booking_trx_id);
                    }
                }

                updateOrderIdDisplay(json.subscription.booking_trx_id);
                updateWhatsappDisplay(json.subscription.phone || phoneInput?.value);

                // Update pricing UI
                const newDisc = parseInt(json.pricing?.discount_amount || 0, 10);
                const newTotal = parseInt(json.pricing?.total || UNIT_PRICE, 10);
                render(newDisc, newTotal);

                hideLoading();
                showToast('success', 'QR Code diperbarui',
                    'Silakan scan QR baru untuk melanjutkan pembayaran.');
            } catch (error) {
                console.error('Regenerate QRIS error:', error);
                hideLoading();
                showToast('error', 'Gagal memperbarui QR Code', 'Terjadi kesalahan. Silakan coba lagi.');
            }
        }
    });
</script>

@isset($subscription)
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const holder = document.getElementById('payment-data');
        if (!holder) return;
        // Start shared poller and wire refresh button to trigger an immediate check
        try {
            const poller = startPaymentPoller(holder, {
                statusElId: 'payment-status'
            });
            const refreshBtn = document.getElementById('btn-refresh');
            refreshBtn?.addEventListener('click', (e) => {
                e.preventDefault();
                poller?.checkNow?.();
            });
        } catch (e) {
            console.error('init poller error', e);
        }
    });
</script>
@endisset
@endpush