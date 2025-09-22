@extends('layouts.master')

@section('content')

<X-navbar />

<!-- Main Container with Enhanced Background -->
<main class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
    <div class="flex flex-col w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-8 sm:gap-12 pt-8 sm:pt-12 pb-16">

        <!-- Enhanced Header Section -->
        <div class="flex flex-col gap-6">
            <!-- Modern Breadcrumb -->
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

            <!-- Enhanced Title Section -->
            <div class="space-y-2">
                <h1 class="font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-900 leading-tight">
                    Booking Account
                </h1>
                <p class="text-slate-600 text-lg">Complete your order to get started with premium access</p>
            </div>
        </div>

        <!-- Enhanced Content Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-5 gap-8 lg:gap-12">

            <!-- Enhanced Product Info Card (Sticky Sidebar) -->
            <aside class="order-2 xl:order-1 xl:col-span-2">
                <div class="sticky top-8">
                    <div class="bg-white rounded-3xl overflow-hidden shadow-xl border border-slate-200/50 backdrop-blur-sm">
                        <!-- Product Image with Gradient Overlay -->
                        <div class="relative w-full aspect-[16/9] bg-gradient-to-br from-slate-100 to-slate-200">
                            <img src="{{ Storage::url($product->thumbnail) }}"
                                class="w-full h-full object-cover"
                                alt="Product thumbnail"
                                loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>

                        <!-- Enhanced Product Details -->
                        <div class="p-6 lg:p-8 space-y-8">
                            <!-- Product Header -->
                            <div class="flex gap-4">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-gradient-to-br from-slate-100 to-slate-200 flex-shrink-0 p-2">
                                    <img src="{{ Storage::url($product->photo) }}"
                                        class="w-full h-full object-contain"
                                        alt="Product icon">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-xl lg:text-2xl text-slate-900 leading-tight mb-2">
                                        {{ $product->name }}
                                    </h3>
                                    <div class="flex items-center gap-2">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-5 h-5 text-amber-400 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <span class="font-bold text-slate-900">4.9</span>
                                        </div>
                                        <span class="text-slate-500 text-sm font-medium">(2,120 Reviews)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Enhanced Pricing Card -->
                            <div class="bg-gradient-to-br from-slate-50 to-white rounded-2xl border border-slate-200 p-6 space-y-6">
                                <!-- Price Header -->
                                <div class="flex items-center justify-between">
                                    <div class="space-y-1">
                                        <div class="text-3xl font-bold text-slate-900">
                                            Rp {{ number_format(!empty($picked) ? $picked['price'] : $product->price_per_person, 0, ',', '.') }}
                                        </div>
                                        <div class="text-sm text-slate-500 font-medium">
                                            @if(!empty($picked) && $picked['is_sharing']) per person @else @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-xl border border-red-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="font-bold text-sm">
                                            @if(!empty($picked))
                                            {{ $picked['duration_value'] }} {{ $picked['duration_unit'] }}
                                            @else
                                            {{ $product->duration }} Bulan
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <hr class="border-slate-200">

                                <!-- Features -->
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        <span class="text-slate-600 font-medium">Account Guarantee</span>
                                    </div>
                                    @if(!empty($picked) && $picked['is_sharing'] && $picked['seats'] > 0)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="text-slate-600 font-medium">{{ $picked['seats'] }} People Max</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Enhanced Form Section -->
            <div class="order-1 xl:order-2 xl:col-span-3 space-y-6">

                <!-- Enhanced Info Banner -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-semibold text-center">
                            Please enter data correctly! We will send the order receipts to your email
                        </p>
                    </div>
                </div>

                <!-- Enhanced Main Form -->
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200/50 overflow-hidden">
                    <form method="POST" action="{{ route('front.booking_store', $product->slug) }}" class="p-8 lg:p-12 space-y-12">
                        @csrf

                        @if(!empty($picked))
                        <input type="hidden" name="package_detail_id" value="{{ $picked['detail_id'] }}">
                        @endif

                        <!-- Enhanced Personal Information Section -->
                        <section class="space-y-8">
                            <div class="space-y-4">
                                <h2 class="text-2xl font-bold text-slate-900">Personal Information</h2>
                                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-emerald-500 rounded-full"></div>
                            </div>

                            <div class="grid gap-8">
                                <!-- Enhanced Name Field -->
                                <div class="space-y-3">
                                    <label class="text-slate-700 font-semibold text-lg">Full Name</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $prefill['name'] }}"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 text-lg font-medium"
                                            placeholder="Enter your full name"
                                            required>
                                    </div>
                                </div>

                                <!-- Enhanced WhatsApp Field -->
                                <div class="space-y-3">
                                    <label class="text-slate-700 font-semibold text-lg">WhatsApp Number</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.465 3.63z" />
                                            </svg>
                                        </div>
                                        <input
                                            type="tel"
                                            name="phone"
                                            id="phone-number"
                                            value="{{ $prefill['phone'] }}"
                                            class=" w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 text-lg font-medium"
                                            placeholder="+62 Enter your WhatsApp number"
                                            required>
                                    </div>
                                </div>

                                <!-- Enhanced Email Field -->
                                <div class="space-y-3">
                                    <label class="text-slate-700 font-semibold text-lg">Email Address</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-purple-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <input
                                            type="email"
                                            name="email"
                                            value="{{ $prefill['email'] }}"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 text-lg font-medium"
                                            placeholder="Enter your email address"
                                            required>
                                    </div>
                                </div>

                                {{-- Coupon Code --}}
                                <div class="space-y-3">
                                    <label class="text-slate-700 font-semibold text-lg">Coupon Code</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M4 5a2 2 0 012-2h4a2 2 0 012 2v2h2l2 2v4a2 2 0 01-2 2h-2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V7z" />
                                            </svg>
                                        </div>
                                        <input
                                            type="text"
                                            name="coupon"
                                            value="{{ $prefill['coupon'] ?? '' }}"
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 text-lg font-medium"
                                            placeholder="Enter coupon (optional)">
                                    </div>
                                </div>
                            </div>
                        </section>

                        @php
                        $seats = (int)($picked['seats'] ?? 1);
                        $perPerson = (int)($picked['price'] ?? $basePrice ?? 0);
                        $isSharing = (bool)($picked['is_sharing'] ?? false); // dari controller
                        $originalPrice = $isSharing ? ($perPerson * max($seats,1)) : $perPerson;
                        @endphp

                        <!-- Enhanced Price Details Section -->
                        <section class="space-y-8">
                            <div class="space-y-4">
                                <h2 class="text-2xl font-bold text-slate-900">Price Details</h2>
                                <div class="w-24 h-1 bg-gradient-to-r from-emerald-500 to-blue-500 rounded-full"></div>
                            </div>

                            <div class="bg-gradient-to-br from-slate-50 to-white rounded-3xl border border-slate-200 p-8 space-y-6">
                                <!-- Price Breakdown -->
                                <div class="space-y-6">
                                    <div class="flex items-center justify-between py-3">
                                        <span class="text-slate-600 font-medium text-lg">Harga</span>
                                        <span class="font-bold text-xl text-slate-900">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                                    </div>

                                    @if(!empty($picked) && $picked['is_sharing'] && $picked['seats'] > 0)
                                    <div class="flex items-center justify-between py-3">
                                        <span class="text-slate-600 font-medium text-lg">Harga Patungan</span>
                                        <span class="font-bold text-xl text-emerald-600">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                                    </div>
                                    @endif

                                    <div class="flex items-center justify-between py-3">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="text-slate-600 font-medium text-lg">Duration</span>
                                        </div>
                                        <span class="font-bold text-xl text-slate-900">
                                            @if(isset($picked))
                                            {{ $picked['duration_value'] }} {{ $picked['duration_unit'] }}
                                            @else
                                            {{ $product->duration }} Bulan
                                            @endif
                                        </span>
                                    </div>

                                    @if(!empty($picked) && $picked['is_sharing'] && $picked['seats'] > 0)
                                    <div class="flex items-center justify-between py-3">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            <span class="text-slate-600 font-medium text-lg">Group Capacity</span>
                                        </div>
                                        <span class="font-bold text-xl text-slate-900">{{ $picked['seats'] }} People</span>
                                    </div>
                                    @endif

                                    <div class="border-t border-slate-200 pt-4">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xl font-bold text-slate-900">Total Price</span>
                                            <span class="text-2xl font-bold text-red-600">Rp {{ number_format($grandTotalAmount, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                        </section>

                        {{-- disini section nya --}}
                        <!-- === Metode Pembayaran === -->
                        <section class="space-y-8">
                            <div class="space-y-4">
                                <h2 class="text-2xl font-bold text-slate-900">Metode Pembayaran</h2>
                                <div class="w-24 h-1 bg-gradient-to-r from-emerald-500 to-blue-500 rounded-full"></div>
                            </div>

                            <!-- Hidden: pilihan akhir yang akan dikirim ke controller -->
                            <input type="hidden" name="payment_method" id="payment_method">
                            @error('payment_method') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                            @php
                                // Kelompok & item metode (SAMAKAN id dengan backend-mu)
                                $groups = [
                                    [
                                        'key' => 'qris',
                                        'title' => 'QRIS',
                                        'desc' => 'Scan QR via e-wallet / mobile banking yang mendukung QRIS',
                                        'items' => [
                                            ['id' => 'qris', 'name' => 'QRIS', 'desc' => 'QR Indonesia Standard'],
                                        ],
                                    ],
                                    [
                                        'key' => 'ewallet',
                                        'title' => 'E-Wallet',
                                        'desc' => 'Bayar pakai dompet digital',
                                        'items' => [
                                            ['id' => 'ewallet_gopay', 'name' => 'GoPay', 'desc' => 'GoPay by Gojek'],
                                            ['id' => 'ewallet_ovo', 'name' => 'OVO', 'desc' => 'OVO e-wallet'],
                                            ['id' => 'ewallet_dana', 'name' => 'DANA', 'desc' => 'DANA e-wallet'],
                                        ],
                                    ],
                                    [
                                        'key' => 'va',
                                        'title' => 'Virtual Account',
                                        'desc' => 'Transfer ke nomor VA bank pilihanmu',
                                        'items' => [
                                            ['id' => 'va_bca', 'name' => 'BCA VA', 'desc' => 'Virtual Account BCA'],
                                            ['id' => 'va_bri', 'name' => 'BRI VA', 'desc' => 'Virtual Account BRI'],
                                            ['id' => 'va_bni', 'name' => 'BNI VA', 'desc' => 'Virtual Account BNI'],
                                            ['id' => 'va_mandiri', 'name' => 'Mandiri VA', 'desc' => 'Virtual Account Mandiri'],
                                        ],
                                    ],
                                    [
                                        'key' => 'minimarket',
                                        'title' => 'Gerai Retail',
                                        'desc' => 'Bayar di minimarket terdekat',
                                        'items' => [
                                            ['id' => 'alfamart', 'name' => 'Alfamart', 'desc' => 'Kode bayar di kasir'],
                                            ['id' => 'indomaret', 'name' => 'Indomaret', 'desc' => 'Kode bayar di kasir'],
                                        ],
                                    ],
                                ];
                            @endphp

                            <div class="space-y-5">
                                <h3 class="font-bold text-xl leading-[25px]">Pilih Metode Pembayaran</h3>

                                <div id="payment-accordions" class="space-y-3">
                                    @foreach ($groups as $g)
                                    <div class="payment-group rounded-2xl bg-white border border-slate-200/70 shadow-sm">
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

                                                <div>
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
                                                <label class="payment-item border border-slate-200 rounded-xl px-4 py-3 flex items-center gap-3 cursor-pointer hover:border-emerald-500 transition">
                                                    <input type="radio" name="__payment_radio" value="{{ $item['id'] }}" class="hidden">
                                                    <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                                        <svg class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path d="M12 2v20M2 12h20" stroke-width="1.5" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="font-medium text-slate-900">{{ $item['name'] }}</p>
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
                            </div>

                            <!-- (Opsional) Modal QRIS -->
                            <div id="qris-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
                                <div class="absolute inset-0 bg-black/40"></div>
                                <div class="relative bg-white w-[92%] max-w-md rounded-2xl shadow-xl p-5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-semibold text-lg">Bayar dengan QRIS</h3>
                                        <button type="button" class="qris-close w-8 h-8 rounded-lg hover:bg-slate-100 grid place-items-center">
                                            <svg class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path d="M6 6l12 12M6 18L18 6" stroke-width="2" stroke-linecap="round"/>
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
                        <!-- === /Metode Pembayaran === -->

                        <button
                            type="submit"
                            class="group relative w-full bg-gradient-to-r from-emerald-500 to-blue-600 hover:from-emerald-600 hover:to-blue-700 text-white font-bold text-xl py-6 px-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-emerald-500/50">
                            <span class="relative flex items-center justify-center gap-3">
                                <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Pesan Sekarang
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </form>
                </div>

                <!-- Enhanced Submit Button -->
            </div>
        </div>
    </div>
</main>

@endsection

@push('after-scripts')
<script src="{{ asset('js/whatsapp-number.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const accordions = document.querySelectorAll('#payment-accordions .payment-group');
    const hiddenMethod = document.getElementById('payment_method');
    const submitBtn = document.querySelector('button[type="submit"]');

    // Toggle accordion
    accordions.forEach(group => {
        const header = group.querySelector('.group-header');
        const content = group.querySelector('.group-content');
        const icon = group.querySelector('.group-icon');

        header.addEventListener('click', () => {
            const isOpen = !content.classList.contains('hidden');
            // Close all
            document.querySelectorAll('#payment-accordions .group-content').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('#payment-accordions .group-icon').forEach(i => i?.classList.remove('rotate-180'));
            // Open current
            if (!isOpen) {
                content.classList.remove('hidden');
                icon?.classList.add('rotate-180');
            }
        });

        // Buka group pertama by default
        if (accordions[0] === group) {
            content.classList.remove('hidden');
            icon?.classList.add('rotate-180');
        }
    });

    // Pilih item → set hidden input + highlight
    document.querySelectorAll('#payment-accordions .payment-item').forEach(item => {
        item.addEventListener('click', () => {
            const radio = item.querySelector('input[type="radio"]');
            const value = radio.value;

            // Unselect visual
            document.querySelectorAll('#payment-accordions .payment-item .select-indicator').forEach(el => {
                el.classList.remove('bg-emerald-500','border-emerald-500');
            });
            // Select this
            item.querySelector('.select-indicator').classList.add('bg-emerald-500','border-emerald-500');

            // Set hidden value
            hiddenMethod.value = value;
        });
    });

    // QRIS modal helpers
    const modal = document.getElementById('qris-modal');
    const openQris = () => { if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); } };
    const closeQris = () => { if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); } };
    document.querySelectorAll('.qris-close').forEach(b => b.addEventListener('click', closeQris));

    // Guard sebelum submit: wajib pilih metode
    submitBtn?.addEventListener('click', (e) => {
        const method = hiddenMethod.value;
        if (!method) {
            e.preventDefault();
            alert('Pilih metode pembayaran terlebih dahulu.');
            document.getElementById('payment-accordions')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }

        // Jika ingin tampilkan modal QRIS sebelum submit:
        if (method === 'qris') {
            e.preventDefault();
            openQris();
            // NOTE: kalau perlu generate QR di backend, panggil AJAX/fetch di sini,
            // lalu set src #qris-image dari response.
        }
        // else: lanjut submit normal (VA/E-Wallet/Minimarket)
    });
});
</script>
@endpush
