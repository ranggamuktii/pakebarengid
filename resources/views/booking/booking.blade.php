@extends('layouts.master')

@section('content')

<X-navbar />

<main class="min-h-screen bg-slate-50">
    <div class="flex flex-col w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-8 sm:gap-12 pt-8 sm:pt-12 pb-16">

        <!-- Header -->
        <div class="flex flex-col gap-6">
            <nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
                <div class="flex items-center gap-2">
                    <span class="font-medium text-slate-500 hover:text-slate-700 transition-colors cursor-pointer">Home</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-medium text-slate-500 hover:text-slate-700 transition-colors cursor-pointer truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <span class="font-semibold text-emerald-600">Checkout</span>
            </nav>

            <div class="space-y-2">
                <!-- kecilin judul -->
                <h1 class="font-bold text-2xl sm:text-3xl lg:text-4xl text-slate-900 leading-tight">
                    Booking Account
                </h1>
                <p class="text-slate-600 text-base sm:text-lg">Complete your order to get started with premium access</p>
            </div>
        </div>

        @php
        $seats = (int)($picked['seats'] ?? 1);
        $perPerson = (int)($picked['price'] ?? $basePrice ?? 0);
        $isSharing = (bool)($picked['is_sharing'] ?? false);
        $originalPrice = $isSharing ? ($perPerson * max($seats,1)) : $perPerson;
        @endphp

        <!-- Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-5 gap-8 lg:gap-12">

            <!-- ===== Right: Price Details (desktop only) ===== -->
            <aside class="hidden xl:block xl:order-2 xl:col-span-2">
                <div class="sticky top-8 space-y-4">
                    <!-- Cooldown (di atas card price details) -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-slate-700 font-medium">Waktu Pembayaran</span>
                        </div>
                        <span id="cooldown-timer" class="font-bold text-slate-900">05:00</span>
                    </div>

                    <!-- Price Details -->
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-bold text-gray-900">Price Details</h3>
                        </div>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Selected Package</span>
                                <span class="font-semibold text-gray-900" id="selected-package">
                                    @if(!empty($picked)) {{ $product->name }} @else Pilih paket terlebih dahulu @endif
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Duration</span>
                                <div class="flex items-center gap-2 bg-red-50 text-red-600 px-2 py-1.5 rounded-2xl border border-red-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="font-bold text-sm">
                                        @if(!empty($picked)) {{ $picked['duration_value'] }} {{ $picked['duration_unit'] }} @else {{ $product->duration }} Bulan @endif
                                    </span>
                                </div>
                            </div>

                            <div class="flex justify-between items-center" id="row-seats" @if(empty($picked) || empty($picked['is_sharing']) || ($picked['seats'] ?? 0) <=0) style="display:none" @endif>
                                <span class="text-gray-600">Jumlah Orang</span>
                                <span class="font-semibold text-gray-900" id="selected-seats">{{ $picked['seats'] ?? '-' }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Base Price</span>
                                <span class="font-semibold text-gray-900" id="base-price">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Platform Fee</span>
                                <span class="font-semibold text-gray-900" id="platform-fee">
                                    Rp {{ number_format(($grandTotalAmount ?? 0) - $originalPrice, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-900">Total Price</span>
                                    <span class="text-xl font-bold text-red-600" id="total-price">
                                        Rp {{ number_format($grandTotalAmount ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol bayar desktop -->
                        <button id="order-button"
                            type="button"
                            disabled
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-4 px-6 rounded-2xl transition-all duration-200 flex items-center justify-center gap-2
         disabled:bg-slate-300 disabled:hover:bg-slate-300 disabled:text-white disabled:cursor-not-allowed">
                            <span id="order-button-text">Pilih Metode Pembayaran</span>
                        </button>

                        <!-- <button
                            id="order-button-mobile"
                            type="button"
                            disabled
                            class="group relative w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-lg py-5 px-8 rounded-2xl shadow-sm transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-emerald-500/30
         disabled:bg-slate-300 disabled:hover:bg-slate-300 disabled:cursor-not-allowed">
                            <span id="order-button-text-mobile" class="relative flex items-center justify-center gap-3">
                                Pilih Metode Pembayaran
                            </span>
                        </button> -->

                    </div>
                </div>
            </aside>

            <!-- Mobile sticky pay bar -->
            <div class="xl:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-slate-200 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
                    <div class="rounded-lg border border-slate-200 text-slate-700 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span id="cooldown-timer-mobile" class="font-medium">05:00</span>
                    </div>

                    <button
                        id="order-button-mobile"
                        type="button"
                        disabled
                        class="group relative w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-lg py-5 px-8 rounded-2xl shadow-sm transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-emerald-500/30
             disabled:bg-slate-300 disabled:hover:bg-slate-300 disabled:cursor-not-allowed">
                        <span id="order-button-text-mobile" class="relative flex items-center justify-center gap-3">
                            Pilih Metode Pembayaran
                        </span>
                    </button>
                </div>
            </div>



            <!-- ===== Left: Info Produk + Form ===== -->
            <div class="order-2 xl:order-1 xl:col-span-3 space-y-6">

                <!-- Info Banner (solid, tanpa gradient) -->
                <div class="bg-blue-600 text-white p-4 sm:p-5 rounded-2xl shadow-sm">
                    <div class="flex items-center justify-center gap-3 text-sm sm:text-base">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-semibold text-center">
                            Please enter data correctly! We will send the order receipts to your email
                        </p>
                    </div>
                </div>

                <!-- Product Info Card (diperkecil) -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-200">
                    <!-- gambar diperkecil & tanpa overlay gradient -->
                    <div class="relative w-full bg-slate-100">
                        <img src="{{ Storage::url($product->thumbnail) }}"
                            class="w-full h-full object-cover"
                            alt="Product thumbnail"
                            loading="lazy">
                    </div>

                    <div class="p-5 lg:p-6 space-y-6">
                        <!-- Product header (rapi & responsif) -->
                        <div class="flex lg:items-center justify-center lg:justify-between gap-4">
                            <!-- Kiri: ikon + nama + badge kecil -->
                            <div class="flex items-start gap-3 flex-1 min-w-0">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden flex-shrink-0">
                                    <img src="{{ Storage::url($product->photo) }}" class="w-full h-full object-contain" alt="Product icon">
                                </div>

                                <div class="min-w-0 ">
                                    <h3 class="font-bold text-lg lg:text-xl text-slate-900 leading-tight mb-1 truncate">
                                        {{ $product->name }}
                                    </h3>

                                    <div class="flex items-center gap-2">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                            <span class="text-slate-600 font-medium">Account Guarantee</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kanan: kartu harga ringkas -->
                            <div class="flex items-center justify-center gap-16">

                                <div class="space-y-2">
                                    @if(!empty($picked) && $picked['is_sharing'] && $picked['seats'] > 0)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="text-slate-600 font-medium">{{ $picked['seats'] }} People Max</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2 text-2xl font-bold text-slate-900">
                                        Rp {{ number_format(!empty($picked) ? $picked['price'] : $product->price_per_person, 0, ',', '.') }}
                                        <div class="text-xs text-slate-500 font-medium">
                                            @if(!empty($picked) && $picked['is_sharing']) / per person @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- Pricing ringkas tanpa gradient -->
                    </div>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <form id="checkout-form" method="POST" action="{{ route('front.booking_store', $product->slug) }}" class="p-6 sm:p-8 lg:p-10 space-y-10">
                        @csrf
                        @if(!empty($picked))
                        <input type="hidden" name="package_detail_id" value="{{ $picked['detail_id'] }}">
                        @endif

                        <!-- Personal Info -->
                        <section class="space-y-6">
                            <div class="space-y-3">
                                <h2 class="text-xl font-bold text-slate-900">Personal Information</h2>
                                <div class="w-20 h-[4px] bg-emerald-600 rounded-full"></div>
                            </div>

                            <!-- responsive: 1 kolom di mobile, 2 kolom >= md -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Full Name -->
                                <div class="space-y-3">
                                    <label for="fullname" class="text-slate-700 font-semibold">Full Name</label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input
                                            id="fullname"
                                            type="text"
                                            name="name"
                                            value="{{ $prefill['name'] }}"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                                            placeholder="Enter your full name"
                                            required
                                            autocomplete="name">
                                    </div>
                                </div>

                                <!-- WhatsApp Number -->
                                <div class="space-y-3">
                                    <label for="phone-number" class="text-slate-700 font-semibold">WhatsApp Number</label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.465 3.63z" />
                                            </svg>
                                        </div>
                                        <input
                                            id="phone-number"
                                            type="tel"
                                            name="phone"
                                            value="{{ $prefill['phone'] }}"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                                            placeholder="+62 Enter your WhatsApp number"
                                            required
                                            inputmode="tel"
                                            autocomplete="tel">
                                    </div>
                                </div>

                                <!-- Email Address -->
                                <div class="space-y-3">
                                    <label for="email" class="text-slate-700 font-semibold">Email Address</label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <input
                                            id="email"
                                            type="email"
                                            name="email"
                                            value="{{ $prefill['email'] }}"
                                            readonly aria-readonly="true"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-100 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                                            placeholder="Enter your email address"
                                            required
                                            autocomplete="email">
                                    </div>
                                </div>

                                <!-- Coupon Code -->
                                <div class="space-y-3">
                                    <label for="coupon" class="text-slate-700 font-semibold">Coupon Code</label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M4 5a2 2 0 012-2h4a2 2 0 012 2v2h2l2 2v4a2 2 0 01-2 2h-2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V7z" />
                                            </svg>
                                        </div>
                                        <input
                                            id="coupon"
                                            type="text"
                                            name="coupon"
                                            value="{{ $prefill['coupon'] ?? '' }}"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                                            placeholder="Enter coupon (optional)"
                                            autocomplete="off">
                                    </div>
                                </div>
                            </div>

                        </section>

                        <!-- Metode Pembayaran -->
                        <section class="space-y-6">
                            <div class="space-y-3">
                                <h2 class="text-xl font-bold text-slate-900">Metode Pembayaran</h2>
                                <div class="w-20 h-[4px] bg-emerald-600 rounded-full"></div>
                            </div>

                            <input type="hidden" name="payment_method" id="payment_method">
                            @error('payment_method') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                            @php
                            $groups = [
                            ['key'=>'qris','title'=>'QRIS','desc'=>'Scan QR via e-wallet / mobile banking','items'=>[
                            ['id'=>'qris','name'=>'QRIS','desc'=>'QR Indonesia Standard']
                            ]],
                            ['key'=>'ewallet','title'=>'E-Wallet','desc'=>'Bayar pakai dompet digital','items'=>[
                            ['id'=>'ewallet_gopay','name'=>'GoPay','desc'=>'GoPay by Gojek'],
                            ['id'=>'ewallet_ovo','name'=>'OVO','desc'=>'OVO e-wallet'],
                            ['id'=>'ewallet_dana','name'=>'DANA','desc'=>'DANA e-wallet'],
                            ]],
                            ['key'=>'va','title'=>'Virtual Account','desc'=>'Transfer ke nomor VA bank pilihanmu','items'=>[
                            ['id'=>'va_bca','name'=>'BCA VA','desc'=>'Virtual Account BCA'],
                            ['id'=>'va_bri','name'=>'BRI VA','desc'=>'Virtual Account BRI'],
                            ['id'=>'va_bni','name'=>'BNI VA','desc'=>'Virtual Account BNI'],
                            ['id'=>'va_mandiri','name'=>'Mandiri VA','desc'=>'Virtual Account Mandiri'],
                            ]],
                            ['key'=>'minimarket','title'=>'Gerai Retail','desc'=>'Bayar di minimarket terdekat','items'=>[
                            ['id'=>'alfamart','name'=>'Alfamart','desc'=>'Kode bayar di kasir'],
                            ['id'=>'indomaret','name'=>'Indomaret','desc'=>'Kode bayar di kasir'],
                            ]],
                            ];
                            @endphp

                            <div id="payment-accordions" class="space-y-3">
                                @foreach ($groups as $g)
                                <div class="payment-group rounded-2xl bg-white border border-slate-200 shadow-sm">
                                    <!-- Header group -->
                                    <button type="button" class="group-header w-full flex items-center justify-between px-5 py-4 rounded-2xl hover:bg-slate-50 transition">
                                        <div class="flex items-center gap-3">
                                            @switch($g['key'])
                                            @case('qris')
                                            <svg class="w-9 h-9 p-2 rounded-xl bg-slate-100 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <rect x="3" y="3" width="7" height="7" rx="2" stroke-width="1.5" />
                                                <rect x="14" y="3" width="7" height="7" rx="2" stroke-width="1.5" />
                                                <rect x="3" y="14" width="7" height="7" rx="2" stroke-width="1.5" />
                                                <path d="M14 14h7v7h-7z" stroke-width="1.5" />
                                                <path d="M16.5 16.5h2v2h-2z" stroke-width="1.5" />
                                            </svg>
                                            @break
                                            @case('ewallet')
                                            <svg class="w-9 h-9 p-2 rounded-xl bg-slate-100 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <rect x="3" y="5" width="18" height="14" rx="3" stroke-width="1.5" />
                                                <path d="M16 10h4" stroke-width="1.5" />
                                            </svg>
                                            @break
                                            @case('va')
                                            <svg class="w-9 h-9 p-2 rounded-xl bg-slate-100 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <rect x="2" y="4" width="20" height="16" rx="2" stroke-width="1.5" />
                                                <path d="M2 10h20" stroke-width="1.5" />
                                            </svg>
                                            @break
                                            @case('minimarket')
                                            <svg class="w-9 h-9 p-2 rounded-xl bg-slate-100 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path d="M3 7h18l-1 10H4L3 7z" stroke-width="1.5" />
                                                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" stroke-width="1.5" />
                                            </svg>
                                            @break
                                            @default
                                            <svg class="w-9 h-9 p-2 rounded-xl bg-slate-100 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <circle cx="12" cy="12" r="9" stroke-width="1.5" />
                                            </svg>
                                            @endswitch

                                            <div class="text-left">
                                                <p class="font-semibold text-slate-900">{{ $g['title'] }}</p>
                                                <p class="text-sm text-slate-500">{{ $g['desc'] }}</p>
                                            </div>
                                        </div>
                                        <svg class="w-5 h-5 text-slate-500 rotate-0 transition-transform group-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>

                                    <!-- Items -->
                                    <div class="group-content hidden px-5 pb-4">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            @foreach ($g['items'] as $item)
                                            <label class="payment-item border border-slate-200 rounded-xl px-4 py-3 flex items-center gap-3 cursor-pointer hover:border-emerald-600 transition">
                                                <input type="radio" name="__payment_radio" value="{{ $item['id'] }}" class="hidden">
                                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path d="M12 2v20M2 12h20" stroke-width="1.5" />
                                                    </svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="font-medium text-slate-900 truncate">{{ $item['name'] }}</p>
                                                    <p class="text-xs text-slate-500">{{ $item['desc'] }}</p>
                                                </div>
                                                <div class="select-indicator w-5 h-5 rounded-full border border-slate-300"></div>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Modal QRIS -->
                            <div id="qris-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
                                <div class="absolute inset-0 bg-black/40"></div>
                                <div class="relative bg-white w-[92%] max-w-md rounded-2xl shadow-xl p-5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-semibold text-lg">Bayar dengan QRIS</h3>
                                        <button type="button" class="qris-close w-8 h-8 rounded-lg hover:bg-slate-100 grid place-items-center">
                                            <svg class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path d="M6 6l12 12M6 18L18 6" stroke-width="2" stroke-linecap="round" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="mt-4 space-y-3">
                                        <img id="qris-image" src="{{ asset('images/qris-placeholder.png') }}" alt="QRIS" class="w-full rounded-xl border">
                                        <p class="text-sm text-slate-600">Scan kode di atas menggunakan aplikasi e-wallet atau mobile banking.</p>
                                        <div class="text-xs text-slate-500">Nominal harus sesuai; jangan bagikan kode ke siapa pun.</div>
                                    </div>
                                    <div class="mt-5 flex items-center justify-end gap-2">
                                        <button type="button" class="qris-close px-4 py-2 rounded-xl border">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Mobile Price Details (non-sticky, muncul di bawah konten) -->
                        <div class="xl:hidden mt-6">
                            <!-- Optional title -->
                            <h3 class="text-lg font-bold text-slate-900 mb-3">Price Details</h3>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Selected Package</span>
                                        <span class="font-semibold text-gray-900">
                                            @if(!empty($picked)) {{ $product->name }} @else Pilih paket terlebih dahulu @endif
                                        </span>
                                    </div>

                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Duration</span>
                                        <div class="flex items-center gap-2 bg-red-50 text-red-600 px-2 py-1.5 rounded-2xl border border-red-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="font-bold text-sm">
                                                @if(!empty($picked)) {{ $picked['duration_value'] }} {{ $picked['duration_unit'] }} @else {{ $product->duration }} Bulan @endif
                                            </span>
                                        </div>
                                    </div>

                                    @if(!empty($picked) && !empty($picked['is_sharing']) && ($picked['seats'] ?? 0) > 0)
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Jumlah Orang</span>
                                        <span class="font-semibold text-gray-900">{{ $picked['seats'] }}</span>
                                    </div>
                                    @endif

                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Base Price</span>
                                        <span class="font-semibold text-gray-900">
                                            Rp {{ number_format($originalPrice, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    @if (!empty($discountAmount) && $discountAmount > 0)
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Discount</span>
                                        <span class="font-semibold text-gray-900">
                                            - Rp {{ number_format($discountAmount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    @endif


                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-base font-bold text-gray-900">Total Price</span>
                                            <span class="text-lg font-bold text-red-600">
                                                Rp {{ number_format($grandTotalAmount ?? 0, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <!-- <button
                            type="submit"
                            class="hidden xl:block group relative w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-lg py-5 px-8 rounded-2xl shadow-sm transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-emerald-500/30">
                            <span class="relative flex items-center justify-center gap-3">
                                Pesan Sekarang
                            </span>
                        </button> -->
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection

@push('after-scripts')
<script src="{{ asset('js/whatsapp-number.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Elemen utama
        const form = document.getElementById('checkout-form');
        const hiddenMethod = document.getElementById('payment_method');

        // Buttons + labels
        const sideButton = document.getElementById('order-button');
        const sideBtnText = document.getElementById('order-button-text');
        const mobileButton = document.getElementById('order-button-mobile');
        const mobileBtnText = document.getElementById('order-button-text-mobile');

        // Timers
        const timerDesktop = document.getElementById('cooldown-timer');
        const timerMobile = document.getElementById('cooldown-timer-mobile');

        // QRIS modal (opsional—default kita submit langsung biar email terkirim)
        const modal = document.getElementById('qris-modal');
        const openQris = () => {
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        };
        const closeQris = () => {
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        };
        document.querySelectorAll('.qris-close').forEach(b => b.addEventListener('click', closeQris));

        // --- Accordion pembayaran
        document.querySelectorAll('#payment-accordions .payment-group').forEach((group, i) => {
            const header = group.querySelector('.group-header');
            const content = group.querySelector('.group-content');
            const icon = group.querySelector('.group-icon');

            header.addEventListener('click', () => {
                const isOpen = !content.classList.contains('hidden');
                document.querySelectorAll('#payment-accordions .group-content').forEach(c => c.classList.add('hidden'));
                document.querySelectorAll('#payment-accordions .group-icon').forEach(ic => ic?.classList.remove('rotate-180'));
                if (!isOpen) {
                    content.classList.remove('hidden');
                    icon?.classList.add('rotate-180');
                }
            });

            if (i === 0) {
                content.classList.remove('hidden');
                icon?.classList.add('rotate-180');
            }
        });

        // --- Pilih metode → simpan value + styling + enable tombol
        document.querySelectorAll('#payment-accordions .payment-item').forEach(item => {
            item.addEventListener('click', () => {
                const radio = item.querySelector('input[type="radio"]');
                const value = radio.value;

                document.querySelectorAll('#payment-accordions .payment-item .select-indicator')
                    .forEach(el => el.classList.remove('bg-emerald-600', 'border-emerald-600'));
                item.querySelector('.select-indicator').classList.add('bg-emerald-600', 'border-emerald-600');

                hiddenMethod.value = value;
                refreshButtons();
            });
        });

        // --- Timer + state tombol
        const COOLDOWN_SECONDS = 300;
        let remaining = COOLDOWN_SECONDS;
        let timerId = null;
        const redirectUrl = "{{ route('front.details', $product->slug) }}";

        const fmt = (s) => {
            const m = Math.floor(s / 60),
                r = s % 60;
            return `${m<10?'0'+m:m}:${r<10?'0'+r:r}`;
        };

        function setBtnState(enabled, labelOn = 'Bayar Sekarang', labelOff = 'Pilih Metode Pembayaran') {
            if (sideButton) {
                sideButton.disabled = !enabled;
                if (sideBtnText) sideBtnText.textContent = enabled ? labelOn : labelOff;
            }
            if (mobileButton) {
                mobileButton.disabled = !enabled;
                if (mobileBtnText) mobileBtnText.textContent = enabled ? labelOn : labelOff;
            }
        }

        function refreshButtons() {
            const hasMethod = (hiddenMethod?.value || '').length > 0;
            const timeOk = remaining > 0;
            if (hasMethod && timeOk) setBtnState(true);
            else setBtnState(false, 'Bayar Sekarang', hasMethod ? 'Menunggu Waktu' : 'Pilih Metode Pembayaran');
        }

        function updateTimerUI() {
            const text = fmt(remaining);
            if (timerDesktop) timerDesktop.textContent = text;
            if (timerMobile) timerMobile.textContent = text;

            if (remaining <= 0) {
                setBtnState(false, 'Bayar Sekarang', 'Waktu Habis — Muat Ulang');
                // auto-redirect saat habis
                window.location.href = redirectUrl;
            }
        }

        function startTimer() {
            updateTimerUI();
            timerId = setInterval(() => {
                remaining = Math.max(0, remaining - 1);
                updateTimerUI();
                if (remaining <= 0) clearInterval(timerId);
            }, 1000);
        }
        startTimer();

        // --- Submit helper (desktop + mobile)
        function handlePayClick(e) {
            const method = hiddenMethod.value;
            if (!method) {
                e.preventDefault();
                alert('Pilih metode pembayaran terlebih dahulu.');
                document.getElementById('payment-accordions')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                return;
            }
            if (remaining <= 0) {
                e.preventDefault();
                return;
            }

            // Jika mau preview QRIS dulu, bisa openQris() di sini — tetapi tetap submit agar email terkirim.
            // if (method === 'qris') { openQris(); }

            form?.submit();
        }
        sideButton?.addEventListener('click', handlePayClick);
        mobileButton?.addEventListener('click', handlePayClick);

        // initial state
        refreshButtons();
    });
</script>

@endpush