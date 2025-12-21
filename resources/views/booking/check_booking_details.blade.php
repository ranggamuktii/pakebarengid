@extends('layouts.master')

@section('content')
@php
// Sumber data utama
$bookingDetails = $bookingDetails
?? ($productSubscription ?? null)
?? ($sub ?? null);

$prod = optional($bookingDetails)->product;
$pkg = optional($bookingDetails)->package
?? optional(optional($bookingDetails)->packageDetail)->package;
$pkgTitle = optional(optional($bookingDetails)->packageDetail)->name
?? optional($bookingDetails)->package_name
?? optional($pkg)->name;
$packageLabel = trim(($prod->name ?? 'Produk') . ($pkgTitle ? ' - ' . $pkgTitle : ''));

// Kapasitas: seats paket → productCapacity (var controller) → capacity produk → 1
$cap = (int)(
optional($pkg)->seats
?? ($productCapacity ?? optional($prod)->capacity ?? 1)
);
if ($cap < 1) $cap=1;

    // Sharing dimatikan, treat semua sebagai private untuk tampilan
    $isSharing=false;

    // Durasi
    $durValue=(int)(
    optional($bookingDetails)->duration
    ?? (
    optional(optional($bookingDetails)->packageDetail)->duration_value
    ?? ($prod->duration_value ?? $prod->duration ?? 0)
    )
    );
    $durUnit = optional(optional($bookingDetails)->packageDetail)->duration_unit
    ?? ($prod->duration_unit ?? 'Bulan');

    // === HARGA TAMPILAN ===
    if ($isSharing) {
    $perSeatGross = (int)(optional($bookingDetails)->price ?? ($prod->price_per_person ?? 0));
    $perSeatNet = (int)(optional($bookingDetails)->total_amount ?? $perSeatGross);

    $perPerson = $perSeatNet;
    $originalPrice = $perSeatGross * max(1, $cap);
    } else {
    $totalGross = (int)(optional($bookingDetails)->price ?? 0);
    $totalNet = (int)(optional($bookingDetails)->total_amount ?? $totalGross);

    $perPerson = $totalNet;
    $originalPrice = $totalGross;
    }

    setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');
    $createdAtStr = optional(optional($bookingDetails)->created_at)
    ? \Carbon\Carbon::parse($bookingDetails->created_at)->locale('id')->isoFormat('ddd, D MMM Y')
    : '-';

    // Fitur grup dimatikan: tidak ada lagi peserta/slot grup
    $participants = collect();
    $remaining = 0;
    $isFull = true;

    // Payment status styling
    $isPaid = (bool) optional($bookingDetails)->is_paid;
    $qrisExpired = optional($bookingDetails)->qris_expires_at
    ? now()->isAfter(optional($bookingDetails)->qris_expires_at)
    : false;

    if ($isPaid) {
    $statusText = 'Lunas';
    $statusColor = 'emerald';
    $statusBg = 'bg-emerald-500';
    } elseif ($qrisExpired) {
    $statusText = 'Expired';
    $statusColor = 'red';
    $statusBg = 'bg-red-500';
    } else {
    $statusText = 'Pending';
    $statusColor = 'amber';
    $statusBg = 'bg-amber-500';
    }

    $issuerLabel = ($bookingDetails && $bookingDetails->issuer)
    ? ucwords(strtolower($bookingDetails->issuer))
    : 'QRIS';
    @endphp

    @if(optional($bookingDetails)->is_paid)
    <x-navbar />

    <style>
        @keyframes floaty {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-3px);
            }
        }

        @keyframes flap {

            0%,
            100% {
                transform: rotate(0);
            }

            50% {
                transform: rotate(-6deg);
            }
        }

        @keyframes pulseSoft {

            0%,
            100% {
                opacity: .85;
            }

            50% {
                opacity: 1;
            }
        }
    </style>

    <main class="flex flex-col w-full max-w-7xl mx-auto px-4 md:px-6 lg:px-8 gap-8 py-8">
        {{-- Breadcrumb --}}
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-2 text-sm">
                <p class="font-medium text-slate-600">Beranda</p>
                <x-heroicon-s-chevron-right class="w-4 h-4 text-slate-400" />
                <p class="font-semibold text-emerald-600">Pesanan Saya</p>
            </div>
            <h1 class="font-bold text-3xl text-slate-900">
                Detail Pesanan Kamu
            </h1>
        </div>

        @if($isSharing)
        {{-- =================== SHARING LAYOUT =================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- LEFT: Main Content (2 cols) --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Tabs --}}
                <div class="grid grid-cols-2 gap-3">
                    <label class="tab-link group cursor-pointer rounded-2xl p-4 bg-white border-2 border-slate-200 transition-all has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50" data-target-tab="#Broadcast-Message-Tab">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-base text-slate-700 group-has-[:checked]:text-emerald-700">
                                Pesan Broadcast
                            </span>
                            <x-heroicon-s-chat-bubble-left class="w-5 h-5 text-slate-400 group-has-[:checked]:text-emerald-600" />
                        </div>
                        <input type="radio" name="tab" class="hidden" checked>
                    </label>
                    <label class="tab-link group cursor-pointer rounded-2xl p-4 bg-white border-2 border-slate-200 transition-all has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50" data-target-tab="#Order-Details-Tab">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-sm sm:text-base text-slate-700 group-has-[:checked]:text-emerald-700">
                                Detail Pesanan
                            </span>
                            <x-heroicon-s-document-text class="w-5 h-5 text-slate-400 group-has-[:checked]:text-emerald-600" />
                        </div>
                        <input type="radio" name="tab" class="hidden">
                    </label>
                </div>

                {{-- Tab Contents --}}
                <div id="Tab-Contents">
                    {{-- Tab: Broadcast --}}
                    <div id="Broadcast-Message-Tab" class="tab-content space-y-6">
                        <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-6">
                            {{-- Product Header --}}
                            <div class="flex items-center justify-between p-5 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-xl overflow-hidden bg-white ring-2 ring-emerald-100 shrink-0">
                                        @if($prod && $prod->photo)
                                        <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                                        @else
                                        <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain" alt="logo">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg text-slate-900">
                                            {{ $prod->name ?? 'Produk' }}
                                        </p>
                                        <p class="text-sm text-emerald-700">
                                            <span class="font-semibold">Rp{{ number_format($perPerson, 0, ',', '.') }}</span>
                                            <span class="font-medium">/orang</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-600 text-white">
                                    <x-heroicon-s-clock class="w-4 h-4" />
                                    <p class="font-semibold text-sm">{{ $durValue }} {{ \App\Support\LocaleHelper::durationUnit($durUnit) }}</p>
                                </div>
                            </div>

                            {{-- Messages Section --}}
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <h2 class="font-bold text-lg sm:text-xl text-slate-900">
                                        Pesan Broadcast
                                    </h2>
                                    @if($isFull)
                                    <span class="px-4 py-2 rounded-full bg-emerald-600 text-white font-semibold text-sm">
                                        Grup Penuh
                                    </span>
                                    @else
                                    <span class="px-4 py-2 rounded-full bg-amber-500 text-white font-semibold text-sm">
                                        Menunggu Anggota
                                    </span>
                                    @endif
                                </div>

                                <div class="flex flex-col items-center justify-center py-12 px-6 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                                    <svg class="w-16 h-16 mb-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="3" y="5" width="18" height="14" rx="3" stroke-width="1.5" />
                                        <path d="M3 8l8.4 5.6a3 3 0 0 0 3.2 0L21 8" stroke-width="1.5" style="animation: floaty 2.2s ease-in-out infinite;" />
                                    </svg>
                                    <p class="font-bold text-lg text-slate-900">
                                        Belum ada pesan broadcast
                                    </p>
                                    <p class="text-sm text-slate-600">
                                        Info penting dari pemesanan akan muncul di sini jika diperlukan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tab: Order Details --}}
                    <div id="Order-Details-Tab" class="tab-content hidden">
                        <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-6">
                            {{-- Header --}}
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-lg sm:text-xl text-slate-900">
                                    Ringkasan Pesanan
                                </h2>
                                @if($isFull)
                                <span class="px-4 py-2 rounded-full bg-emerald-600 text-white font-semibold text-sm">
                                    Grup Penuh
                                </span>
                                @else
                                <span class="px-4 py-2 rounded-full bg-amber-500 text-white font-semibold text-sm">
                                    Menunggu Anggota
                                </span>
                                @endif
                            </div>

                            {{-- Product Info --}}
                            <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-200 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 rounded-xl overflow-hidden bg-white ring-2 ring-emerald-100 shrink-0">
                                            @if($prod && $prod->photo)
                                            <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                                            @else
                                            <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain" alt="logo">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-base sm:text-lg text-slate-900">
                                                {{ $prod->name ?? 'Produk' }}
                                            </p>
                                            <p class="text-sm text-emerald-700">
                                                <span class="font-semibold">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                                                <span class="font-medium">/orang</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-600 text-white">
                                        <x-heroicon-s-clock class="w-4 h-4" />
                                        <p class="font-semibold text-sm">{{ $durValue }} {{ \App\Support\LocaleHelper::durationUnit($durUnit) }}</p>
                                    </div>
                                </div>

                                {{-- Garansi Info --}}
                                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                                    <div class="flex gap-3">
                                        <div class="flex-shrink-0">
                                            <svg class="w-6 h-6 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <div class="text-amber-800">
                                            <p class="font-medium text-sm mb-1">
                                                Garansi pengembalian biaya atau penggantian jika peralatan tidak berfungsi sebagaimana mestinya di awal masa sewa.
                                            </p>
                                            <p class="text-xs">
                                                <strong>Cara klaim:</strong> Dokumentasikan kondisi peralatan (foto atau video) lalu kirim ke admin Pakebareng untuk pengecekan.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-emerald-200 pt-4 space-y-4">
                                    {{-- Customer Data --}}
                                    <div class="space-y-3">
                                        <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                                            <x-heroicon-s-user class="w-5 h-5 text-emerald-600" />
                                            Data Pemesan
                                        </h3>
                                        <div class="grid grid-cols-1 gap-3">
                                            <div class="flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-200">
                                                <x-heroicon-s-user-circle class="w-5 h-5 text-emerald-600 shrink-0" />
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs text-slate-500 font-medium">Nama Lengkap</p>
                                                    <p class="font-semibold text-sm text-slate-900 truncate">{{ $bookingDetails->name ?? '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-200">
                                                <x-heroicon-s-envelope class="w-5 h-5 text-emerald-600 shrink-0" />
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs text-slate-500 font-medium">Email</p>
                                                    <p class="font-semibold text-sm text-slate-900 truncate">{{ $bookingDetails->email ?? '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-200">
                                                <x-heroicon-s-phone class="w-5 h-5 text-emerald-600 shrink-0" />
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs text-slate-500 font-medium">Nomor WhatsApp</p>
                                                    <p class="font-semibold text-sm text-slate-900">{{ $bookingDetails->phone ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Order Info Section --}}
                                    <div class="space-y-3">
                                        <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                                            <x-heroicon-s-calendar class="w-5 h-5 text-emerald-600" />
                                            Informasi Pesanan
                                        </h3>
                                        {{-- Booking Info Grid --}}
                                        <div class="grid grid-cols-2 gap-3">
                                            <div class="p-3 rounded-xl bg-white border border-slate-200">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <x-heroicon-s-clock class="w-5 h-5 text-emerald-600" />
                                                    <span class="text-xs font-medium text-slate-600">Durasi Sewa</span>
                                                </div>
                                                <p class="font-semibold text-base text-slate-900">{{ $durValue }} {{ \App\Support\LocaleHelper::durationUnit($durUnit) }}</p>
                                            </div>

                                            <div class="p-3 rounded-xl bg-white border border-slate-200">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <x-heroicon-s-clock class="w-4 h-4 text-emerald-600" />
                                                    <span class="text-xs font-medium text-slate-600">Durasi</span>
                                                </div>
                                                <p class="font-semibold text-sm text-slate-900">{{ $durValue }} {{ \App\Support\LocaleHelper::durationUnit($durUnit) }}</p>
                                            </div>

                                            <div class="p-3 rounded-xl bg-white border border-slate-200">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <x-heroicon-s-user-group class="w-4 h-4 text-emerald-600" />
                                                    <span class="text-xs font-medium text-slate-600">Kapasitas</span>
                                                </div>
                                                <p class="font-semibold text-sm text-slate-900">{{ $cap }} Orang</p>
                                            </div>

                                            <div class="p-3 rounded-xl bg-white border border-slate-200">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <x-heroicon-s-check-circle class="w-4 h-4 text-emerald-600" />
                                                    <span class="text-xs font-medium text-slate-600">Status</span>
                                                </div>
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-{{ $statusColor }}-100 border border-{{ $statusColor }}-200 text-{{ $statusColor }}-700 font-semibold text-sm">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-{{ $statusColor }}-500 {{ $isPaid ? '' : 'animate-pulse' }}"></span>
                                                    {{ $statusText }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Price Breakdown --}}
                                        <div class="space-y-2 p-4 rounded-xl bg-white border border-slate-200">
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-slate-600">Harga Original ({{ $cap }} orang)</span>
                                                <span class="font-semibold text-slate-900">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                                            </div>
                                            @if($originalPrice != ($perPerson * $cap))
                                            <div class="flex items-center justify-between text-sm border-t border-slate-100 pt-2">
                                                <span class="text-red-600 flex items-center gap-1">
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M21 5c-1.11-.35-2.33-.5-3.5-.5-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-.6-.45-1.25-.75-2-1zm0 13.5c-1.1-.35-2.3-.5-3.5-.5-1.7 0-4.15.65-5.5 1.5V8c1.35-.85 3.8-1.5 5.5-1.5 1.2 0 2.4.15 3.5.5v11.5z" />
                                                    </svg>
                                                    Diskon
                                                </span>
                                                <span class="font-semibold text-red-600">-Rp {{ number_format($originalPrice - ($perPerson * $cap), 0, ',', '.') }}</span>
                                            </div>
                                            @endif
                                            <div class="flex items-center justify-between pt-2 border-t border-slate-200">
                                                <span class="font-bold text-base text-slate-900">Total per Orang</span>
                                                <span class="font-bold text-lg text-emerald-600">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        {{-- Payment Method --}}
                                        <div class="flex items-center justify-between p-4 rounded-xl bg-emerald-600 text-white">
                                            <div class="flex items-center gap-2">
                                                <x-heroicon-s-credit-card class="w-5 h-5" />
                                                <span class="font-semibold text-sm">Metode Pembayaran</span>
                                            </div>
                                            <span class="px-3 py-1.5 rounded-lg bg-white/20 font-semibold text-sm backdrop-blur-sm">
                                                {{ $issuerLabel }}
                                            </span>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Anggota Sidebar (1 col) --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden sticky top-6">
                        {{-- Header --}}
                        <div class="relative px-6 py-8 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white overflow-hidden">
                            <img src="{{ asset('assets/images/backgrounds/header-lines-bg-small.svg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20" alt="background">
                            <div class="relative text-center">
                                <p class="text-sm font-medium text-emerald-100 mb-1">
                                    ID Pemesanan
                                </p>
                                <p class="text-2xl font-bold">
                                    {{ optional($bookingDetails)->booking_trx_id ?? '-' }}
                                </p>
                            </div>
                        </div>

                        {{-- Anggota List --}}
                        <div class="p-6 space-y-4">
                            <h2 class="font-bold text-base sm:text-lg text-slate-900">
                                Anggota Grup {{ $participants->count() }}/{{ $cap }}
                            </h2>
                            <div class="border-t border-slate-200"></div>

                            <div class="space-y-4 max-h-96 overflow-y-auto">
                                @foreach ($participants as $p)
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-slate-100 shrink-0">
                                        <img src="{{ asset('assets/images/icons/member.svg') }}" class="w-full h-full object-cover" alt="icon">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-base text-slate-900 truncate">
                                            {{ $p->name ?? 'Anggota' }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            Bergabung {{ optional($p->created_at) ? \Carbon\Carbon::parse($p->created_at)->locale('id')->isoFormat('ddd, D MMM Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                                @endforeach

                                @for ($i = 0; $i < $remaining; $i++)
                                    <div class="flex items-center gap-3" style="animation: pulseSoft 2.4s ease-in-out infinite;">
                                    <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-slate-100 shrink-0">
                                        <img src="{{ asset('assets/images/icons/waiting-member.svg') }}" class="w-full h-full object-cover" alt="icon">
                                    </div>
                                    <p class="text-sm italic text-slate-500">
                                        Menunggu anggota lain...
                                    </p>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @else
        {{-- =================== PRIVATE LAYOUT =================== --}}
        <div class="space-y-6">
            {{-- Header Card --}}
            <div class="relative rounded-3xl overflow-hidden border border-slate-200">
                <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 p-8 text-white bg-gradient-to-br from-emerald-500 to-emerald-600">
                    <img src="{{ asset('assets/images/backgrounds/header-lines-bg.svg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20" alt="background">

                    {{-- Product Info --}}
                    <div class="relative flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-white/10 ring-2 ring-white/20 shrink-0">
                            @if($prod && $prod->photo)
                            <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                            @else
                            <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain invert-[.9]" alt="logo">
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-xl text-white">
                                {{ $prod->name ?? 'Produk' }}
                            </p>
                            <p class="text-sm text-white/90">
                                <span class="font-semibold text-lg">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                                <span class="font-medium">/{{ \App\Support\LocaleHelper::durationUnit($durUnit, false) }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Booking Code --}}
                    <div class="relative flex items-center justify-between gap-3 rounded-2xl px-5 py-3 bg-transparent text-white border-2 border-white/30">
                        <div class="leading-tight">
                            <p class="text-white/80 text-xs uppercase tracking-wide font-medium">
                                ID Pemesanan
                            </p>
                            <p id="booking-code-private" class="font-bold text-lg font-mono tracking-wider select-all">
                                {{ optional($bookingDetails)->booking_trx_id ?? '-' }}
                            </p>
                        </div>
                        <button type="button" onclick="copyBookingCode(event, 'booking-code-private')" class="grid place-items-center w-10 h-10 shrink-0 rounded-xl bg-white/20 hover:bg-white/30 active:scale-95 transition text-white shadow-md" aria-label="Copy booking code">
                            <x-heroicon-s-document-duplicate class="w-5 h-5" />
                        </button>
                    </div>

                    {{-- Booking Date --}}
                    <div class="relative flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 ring-1 ring-white/25 backdrop-blur">
                        <x-heroicon-s-calendar class="w-4 h-4" />
                        <p class="font-semibold text-sm">{{ $createdAtStr }}</p>
                    </div>
                </div>
            </div>

            {{-- Garansi Info --}}
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                <div class="flex gap-3">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="text-amber-800">
                        <p class="font-medium text-sm mb-1">
                            Garansi pengembalian biaya atau penggantian jika peralatan tidak berfungsi sebagaimana mestinya di awal masa sewa.
                        </p>
                        <p class="text-xs">
                            <strong>Cara klaim:</strong> Dokumentasikan kondisi peralatan (foto atau video) lalu kirim ke admin Pakebareng untuk pengecekan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Order Details --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-8 space-y-6">
                {{-- Customer Data --}}
                <div class="space-y-3">
                    <h3 class="font-bold text-lg text-slate-900 flex items-center gap-2">
                        <x-heroicon-s-user class="w-5 h-5 text-emerald-600" />
                        Data Pemesan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <x-heroicon-s-user-circle class="w-5 h-5 text-emerald-600 shrink-0" />
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-slate-500 font-medium">Nama Lengkap</p>
                                <p class="font-semibold text-sm text-slate-900 truncate">{{ $bookingDetails->name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <x-heroicon-s-envelope class="w-5 h-5 text-emerald-600 shrink-0" />
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-slate-500 font-medium">Email</p>
                                <p class="font-semibold text-sm text-slate-900 truncate">{{ $bookingDetails->email ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <x-heroicon-s-phone class="w-5 h-5 text-emerald-600 shrink-0" />
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-slate-500 font-medium">Nomor WhatsApp</p>
                                <p class="font-semibold text-sm text-slate-900">{{ $bookingDetails->phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            {{-- Price Summary --}}
            <div class="space-y-4">
                <h3 class="font-bold text-base sm:text-lg text-slate-900">Detail Pemesanan</h3>
                <div class="space-y-3 p-5 rounded-2xl bg-gradient-to-br from-slate-50 to-white border border-slate-200">
                    {{-- Pilihan Paket --}}
                    <div class="flex items-center justify-between text-sm pb-3 border-b border-slate-200">
                        <div class="flex items-center gap-2">
                            <x-heroicon-s-cube class="w-4 h-4 text-slate-500" />
                            <span class="text-slate-600 font-medium">Pilihan Paket</span>
                        </div>
                        <span class="text-slate-900 font-semibold">{{ $packageLabel }}</span>
                    </div>

                    {{-- Durasi --}}
                    <div class="flex items-center justify-between text-sm pb-3 border-b border-slate-200">
                        <div class="flex items-center gap-2">
                            <x-heroicon-s-clock class="w-4 h-4 text-slate-500" />
                            <span class="text-slate-600 font-medium">Durasi</span>
                        </div>
                        <span class="text-slate-900 font-semibold">{{ $durValue }} {{ \App\Support\LocaleHelper::durationUnit($durUnit) }}</span>
                    </div>

                    {{-- Harga Produk --}}
                    <div class="flex items-center justify-between text-sm pb-3 border-b border-slate-200">
                        <div class="flex items-center gap-2">
                            <x-heroicon-s-wallet class="w-4 h-4 text-slate-500" />
                            <span class="text-slate-600 font-medium">Harga Produk</span>
                        </div>
                        <span class="text-slate-900 font-semibold">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                    </div>

                    {{-- Diskon --}}
                    @if($originalPrice != $perPerson)
                    <div class="flex items-center justify-between text-sm pb-3 border-b border-red-200">
                        <div class="flex items-center gap-2">
                            <x-heroicon-s-tag class="w-4 h-4 text-red-600" />
                            <span class="text-red-600 font-medium">Diskon {{ (optional($bookingDetails)->coupon)->code ?? 'Kupon' }}</span>
                        </div>
                        <span class="text-red-600 font-semibold">-Rp {{ number_format($originalPrice - $perPerson, 0, ',', '.') }}</span>
                    </div>
                    @endif

                    {{-- Status Pembayaran --}}
                    <div class="flex items-center justify-between text-sm pb-3 border-b border-slate-200">
                        <div class="flex items-center gap-2">
                            <x-heroicon-s-check-circle class="w-4 h-4 text-slate-500" />
                            <span class="text-slate-600 font-medium">Status</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-{{ $statusColor }}-100 border border-{{ $statusColor }}-200 text-{{ $statusColor }}-700 font-semibold text-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-{{ $statusColor }}-500 {{ $isPaid ? '' : 'animate-pulse' }}"></span>
                            {{ $statusText }}
                        </span>
                    </div>

                    {{-- Total Pembayaran --}}
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-slate-900 font-bold text-base sm:text-lg">Total Pembayaran</span>
                        <span class="text-emerald-600 font-bold text-lg sm:text-xl">Rp {{ number_format((int)(optional($bookingDetails)->total_amount ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
                    <div class="flex items-center gap-2">
                        <x-heroicon-s-credit-card class="w-5 h-5" />
                        <span class="font-semibold text-sm">Metode Pembayaran</span>
                    </div>
                    <span class="px-4 py-2 rounded-lg bg-white text-emerald-700 font-bold text-base shadow-sm">{{ $issuerLabel }}</span>
                </div>
            </div>
        </div>
        </div>
        @endif
    </main>

    @else
    {{-- UNPAID STATE (PENDING/EXPIRED) - COMPACT DESIGN --}}
    <x-navbar />
    <main class="flex flex-col w-full max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-8 gap-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm">
            <p class="font-medium text-slate-600">Beranda</p>
            <x-heroicon-s-chevron-right class="w-4 h-4 text-slate-400" />
            <p class="font-semibold text-emerald-600">Detail Pesanan</p>
        </div>

        {{-- Status Banner --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="relative px-4 sm:px-6 py-6 {{ $qrisExpired ? 'bg-gradient-to-br from-red-500 to-red-600' : 'bg-gradient-to-br from-amber-500 to-amber-600' }} text-white">
                <img src="{{ asset('assets/images/backgrounds/header-lines-bg-small.svg') }}"
                    class="absolute inset-0 w-full h-full object-cover opacity-20"
                    alt="background">

                <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">

                    {{-- Status Info --}}
                    <div class="flex items-center gap-3 flex-1">
                        @if($qrisExpired)
                        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-sm shrink-0">
                            <x-heroicon-s-x-circle class="w-7 h-7" />
                        </div>
                        @else
                        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-sm shrink-0">
                            <x-heroicon-s-clock class="w-7 h-7 animate-pulse" />
                        </div>
                        @endif
                        <div class="flex-1">
                            <p class="text-white/90 text-sm font-medium">Status Pembayaran</p>
                            <p class="font-bold text-xl">{{ $statusText }}</p>
                        </div>
                    </div>

                    {{-- Booking ID --}}
                    <div class="w-full sm:w-auto flex items-center justify-between gap-2 px-4 py-3 rounded-xl bg-white/15 backdrop-blur-md border border-white/30">
                        <div class="flex flex-col items-start min-w-0 flex-1">
                            <p class="text-white/80 text-xs font-medium uppercase tracking-wide">ID Pemesanan</p>
                            <p id="booking-code-unpaid"
                                class="font-bold text-sm sm:text-base font-mono tracking-wider select-all truncate w-full">
                                {{ $bookingDetails->booking_trx_id }}
                            </p>
                        </div>
                        <button type="button"
                            onclick="copyBookingCode(event, 'booking-code-unpaid')"
                            class="grid place-items-center w-9 h-9 shrink-0 rounded-lg bg-white/20 hover:bg-white/30 active:scale-95 transition text-white"
                            aria-label="Copy booking code">
                            <x-heroicon-s-document-duplicate class="w-4 h-4" />
                        </button>
                    </div>

                </div>
            </div>


            {{-- Status Message --}}
            <div class="p-4 sm:p-6 {{ $qrisExpired ? 'bg-red-50 border-t-2 border-red-200' : 'bg-amber-50 border-t-2 border-amber-200' }}">
                @if($qrisExpired)
                <div class="flex flex-col sm:flex-row items-start gap-3">
                    <x-heroicon-s-exclamation-triangle class="w-5 h-5 text-red-600 shrink-0 mt-0.5 mx-auto sm:mx-0" />
                    <div class="space-y-1 text-center sm:text-left">
                        <p class="font-bold text-base text-red-900">QR Code Pembayaran Telah Expired</p>
                        <p class="text-sm text-red-700">Waktu pembayaran telah habis. Silakan buat pesanan baru untuk melanjutkan penyewaan peralatan.</p>
                    </div>
                </div>
                @else
                <div class="flex flex-col sm:flex-row items-start gap-3">
                    <x-heroicon-s-information-circle class="w-5 h-5 text-amber-600 shrink-0 mt-0.5 mx-auto sm:mx-0" />
                    <div class="space-y-1 text-center sm:text-left">
                        <p class="font-bold text-base text-amber-900">Menunggu Pembayaran</p>
                        <p class="text-sm text-amber-700">Selesaikan pembayaran sebelum {{ optional($bookingDetails->qris_expires_at)->locale('id')->isoFormat('D MMM Y, HH:mm') ?? 'waktu habis' }} untuk mengaktifkan pesanan sewa peralatan.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- QR Code Section --}}
            <div class="lg:col-span-2 space-y-6">
                @if(!$qrisExpired && optional($bookingDetails)->qris_url)
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h2 class="font-bold text-lg text-slate-900 mb-4 flex items-center gap-2">
                        <x-heroicon-s-qr-code class="w-5 h-5 text-emerald-600" />
                        Scan untuk Bayar
                    </h2>
                    <div class="flex flex-col items-center gap-4">
                        <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-white border-2 border-emerald-200">
                            <img src="{{ $bookingDetails->qris_url }}" alt="QR Code" class="w-56 h-56 object-contain" id="qris-image">
                        </div>
                        <div class="text-center space-y-2">
                            <p class="font-semibold text-base text-slate-900">{{ $issuerLabel }}</p>
                            <p class="text-sm text-slate-600">Gunakan aplikasi pembayaran digitalmu</p>
                        </div>
                        <a href="{{ $bookingDetails->qris_url }}" download class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition active:scale-95">
                            <x-heroicon-s-arrow-down-tray class="w-5 h-5" />
                            Unduh QR Code
                        </a>
                    </div>

                    {{-- Auto-refresh status --}}
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" id="polling-indicator"></div>
                                <p class="text-sm text-slate-700 font-medium" id="polling-status">Memeriksa status pembayaran...</p>
                            </div>
                            <button onclick="checkPaymentStatusNow()" id="manual-refresh-btn" class="px-4 py-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-sm transition active:scale-95">
                                <x-heroicon-s-arrow-path class="w-4 h-4 inline-block" id="refresh-icon" />
                            </button>
                        </div>
                    </div>

                    {{-- Hidden data for polling --}}
                    <div id="payment-polling-data"
                        data-booking-trx="{{ $bookingDetails->booking_trx_id }}"
                        data-phone="{{ $bookingDetails->phone }}"
                        data-is-paid="{{ $bookingDetails->is_paid ? '1' : '0' }}"
                        data-qris-expired="{{ $qrisExpired ? '1' : '0' }}"
                        class="hidden"></div>
                </div>
                @elseif($qrisExpired)
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-red-100 flex items-center justify-center mb-4">
                        <x-heroicon-s-clock class="w-10 h-10 text-red-600" />
                    </div>
                    <h3 class="font-bold text-xl text-slate-900 mb-2">QR Code Tidak Tersedia</h3>
                    <p class="text-slate-600 mb-6">Waktu pembayaran telah habis. Buat pesanan baru untuk mendapatkan QR code.</p>
                    <a href="{{ route('front.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                        <x-heroicon-s-shopping-cart class="w-5 h-5" />
                        Buat Pesanan Baru
                    </a>
                </div>
                @endif
            </div>

            {{-- Order Summary Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5 sticky top-6">

                    {{-- Header --}}
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-bold text-lg text-slate-900">Ringkasan Pesanan</h2>
                        <div class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-100">
                            <span class="text-[11px] font-semibold text-emerald-700 tracking-wide">
                                CEK KEMBALI PESANAN
                            </span>
                        </div>
                    </div>

                    {{-- Product & Total Price Highlight --}}
                    <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white p-5 space-y-4 shadow-lg shadow-emerald-600/30">
                        {{-- Product Header --}}
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 rounded-xl overflow-hidden bg-white/10 ring-2 ring-white/20 backdrop-blur-sm flex-shrink-0">
                                @if($prod && $prod->photo)
                                <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain p-1" alt="Ikon produk">
                                @else
                                <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain p-1 invert" alt="Ikon produk">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white/80 text-xs font-medium uppercase tracking-wide">Produk</p>
                                <p class="font-bold text-lg text-white truncate">{{ $prod->name ?? 'Produk' }}</p>
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div class="border-t border-white/20"></div>

                        {{-- Total & Payment Info --}}
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex-1">
                                <p class="text-white/80 text-xs font-medium uppercase tracking-wide mb-1">Total Pembayaran</p>
                                <p class="font-extrabold text-2xl text-white">
                                    Rp {{ number_format((int)(optional($bookingDetails)->total_amount ?? 0), 0, ',', '.') }}
                                </p>

                                {{-- Garansi Peralatan Trust Badge --}}
                                <div class="flex items-center gap-1.5 mt-2">
                                    <svg class="w-3.5 h-3.5 text-emerald-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span class="text-[11px] font-semibold text-emerald-100 tracking-wide">GARANSI PERALATAN</span>
                                </div>
                            </div>

                            {{-- Payment Method Badge --}}
                            <div class="flex flex-col items-end gap-2">
                                <div class="flex items-center gap-1.5 text-white/80">
                                    <x-heroicon-s-credit-card class="w-3.5 h-3.5" />
                                    <span class="text-[10px] font-medium uppercase tracking-wider">Metode</span>
                                </div>
                                <span class="px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm border border-white/30 font-bold text-sm">
                                    {{ $issuerLabel }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Detail Pesanan --}}
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-4">
                        <h3 class="font-semibold text-sm text-slate-800">Detail Pesanan</h3>

                        {{-- Layanan / Produk (minimal branding, icon kecil inline) --}}
                        <div class="space-y-2 text-sm">

                            {{-- Paket --}}
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-600">Paket</span>
                                <span class="font-semibold text-slate-900 text-right truncate">
                                    {{ $packageLabel }}
                                </span>
                            </div>

                            {{-- Durasi --}}
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-600">Durasi</span>
                                <span class="font-semibold text-slate-900 text-right">
                                    {{ $durValue }} {{ \App\Support\LocaleHelper::durationUnit($durUnit) }}
                                </span>
                            </div>

                            {{-- Harga Produk --}}
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-600">Harga Produk</span>
                                <span class="font-semibold text-slate-900 text-right">
                                    Rp {{ number_format($originalPrice, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- Diskon (jika ada) --}}
                            @if($originalPrice != $perPerson)
                            <div class="flex items-center justify-between gap-2 py-2 px-3 -mx-3 rounded-lg bg-red-50 border border-red-100">
                                <div class="flex items-center gap-1.5">
                                    <x-heroicon-s-tag class="w-3.5 h-3.5 text-red-600" />
                                    <span class="text-red-600 font-medium">Diskon</span>
                                </div>
                                <span class="font-bold text-red-600 text-right">
                                    -Rp {{ number_format($originalPrice - $perPerson, 0, ',', '.') }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Customer Data --}}
                    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-sm text-slate-800">Data Pemesan</h3>
                            <span class="text-[11px] text-slate-400">Pastikan data sudah benar</span>
                        </div>

                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center">
                                    <x-heroicon-s-user class="w-4 h-4 text-slate-500" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="block text-[11px] text-slate-400">Nama</span>
                                    <span class="text-slate-900 font-medium truncate">
                                        {{ $bookingDetails->name ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center">
                                    <x-heroicon-s-envelope class="w-4 h-4 text-slate-500" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="block text-[11px] text-slate-400">Email</span>
                                    <span class="text-slate-900 font-medium truncate">
                                        {{ $bookingDetails->email ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center">
                                    <x-heroicon-s-phone class="w-4 h-4 text-slate-500" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="block text-[11px] text-slate-400">No. Telepon</span>
                                    <span class="text-slate-900 font-medium">
                                        {{ $bookingDetails->phone ?? '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- (Opsional) CTA di luar snippet ini, biasanya di bawah sidebar utama --}}
                    {{-- <button class="w-full mt-2 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm shadow-sm">
            Bayar Sekarang
        </button> --}}
                </div>
            </div>


        </div>
    </main>
    @endif
    @endsection

    @push('after-scripts')
    <script src="{{ asset('js/nav-tab.js') }}"></script>
    <script src="{{ asset('js/copy.js') }}"></script>
    <script src="{{ asset('js/file-upload.js') }}"></script>
    <script src="{{ asset('js/inline-preview.js') }}" defer></script>
    <script>
        function copyBookingCode(event, elementId) {
            const element = document.getElementById(elementId);
            if (!element) return;

            const text = element.textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
                // Show toast notification
                showToast('Kode booking berhasil disalin!');

                // Optional: briefly change icon to checkmark
                if (event && event.currentTarget) {
                    const button = event.currentTarget;
                    const originalHTML = button.innerHTML;
                    button.innerHTML = '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>';

                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                    }, 1500);
                }
            }).catch(err => {
                console.error('Failed to copy:', err);
                showToast('Gagal menyalin kode', 'error');
            });
        }

        function showToast(message, type = 'success') {
            // Remove existing toast if any
            const existingToast = document.getElementById('copy-toast');
            if (existingToast) existingToast.remove();

            // Create toast element
            const toast = document.createElement('div');
            toast.id = 'copy-toast';
            toast.className = `fixed top-6 left-1/2 -translate-x-1/2 z-50 px-6 py-3 rounded-xl shadow-lg backdrop-blur-sm flex items-center gap-2 transition-all duration-300 cursor-pointer ${
                type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'
            }`;

            toast.innerHTML = `
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    ${type === 'success' 
                        ? '<path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>'
                        : '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>'
                    }
                </svg>
                <span class="font-semibold flex-1">${message}</span>
                <button type="button" onclick="this.closest('#copy-toast').remove()" class="opacity-80 hover:opacity-100 transition ml-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            `;

            document.body.appendChild(toast);

            // Animate in
            setTimeout(() => toast.style.opacity = '1', 10);

            // Remove after 3 seconds
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // ===== AUTO PAYMENT POLLING SYSTEM =====
        const API_CHECK_URL = '{{ route("api.check_payment_status") }}';
        let pollingInterval = null;
        let pollingTimer = 3000; // Start at 3 seconds for fast response
        const MAX_POLLING_INTERVAL = 10000; // Max 10 seconds
        let consecutiveFailures = 0;

        function checkPaymentStatusNow() {
            const data = document.getElementById('payment-polling-data');
            if (!data) return;

            const bookingTrx = data.dataset.bookingTrx;
            const phone = data.dataset.phone;
            const isPaid = data.dataset.isPaid === '1';
            const isExpired = data.dataset.qrisExpired === '1';

            // Stop if already paid or expired
            if (isPaid || isExpired) {
                stopPolling('Pembayaran selesai');
                return;
            }

            // Show loading state
            updatePollingStatus('Memeriksa pembayaran...', true);

            // Rotate refresh icon
            const icon = document.getElementById('refresh-icon');
            if (icon) {
                icon.classList.add('animate-spin');
            }

            // Call backend to check payment status via Midtrans
            fetch(API_CHECK_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        booking_trx_id: bookingTrx,
                        phone: phone
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.is_paid) {
                        // Payment successful! Reload to show success page
                        showToast('success', 'Pembayaran berhasil! Memuat ulang halaman...');
                        stopPolling('Pembayaran berhasil');
                        setTimeout(() => window.location.reload(), 800);
                    } else {
                        // Still pending - continue polling
                        consecutiveFailures = 0;
                        updatePollingStatus('Menunggu pembayaran...', false);
                        // Gradually increase polling interval
                        pollingTimer = Math.min(MAX_POLLING_INTERVAL, pollingTimer + 500);
                    }

                    if (icon) {
                        icon.classList.remove('animate-spin');
                    }
                })
                .catch(error => {
                    console.error('Polling error:', error);
                    consecutiveFailures++;
                    updatePollingStatus('Gagal memeriksa status', false);

                    if (icon) {
                        icon.classList.remove('animate-spin');
                    }

                    // Slow down polling on errors
                    if (consecutiveFailures >= 3) {
                        pollingTimer = MAX_POLLING_INTERVAL;
                    }
                });
        }

        function updatePollingStatus(message, isChecking) {
            const statusEl = document.getElementById('polling-status');
            const indicator = document.getElementById('polling-indicator');

            if (statusEl) {
                statusEl.textContent = message;
            }

            if (indicator) {
                if (isChecking) {
                    indicator.classList.add('animate-pulse', 'bg-blue-500');
                    indicator.classList.remove('bg-emerald-500');
                } else {
                    indicator.classList.add('animate-pulse', 'bg-emerald-500');
                    indicator.classList.remove('bg-blue-500');
                }
            }
        }

        function stopPolling(reason) {
            if (pollingInterval) {
                clearInterval(pollingInterval);
                pollingInterval = null;
            }

            const indicator = document.getElementById('polling-indicator');
            if (indicator) {
                indicator.classList.remove('animate-pulse');
            }

            updatePollingStatus(reason || 'Polling dihentikan', false);
        }

        function startPolling() {
            const data = document.getElementById('payment-polling-data');
            if (!data) return;

            const isPaid = data.dataset.isPaid === '1';
            const isExpired = data.dataset.qrisExpired === '1';

            // Don't start polling if already paid or expired
            if (isPaid || isExpired) {
                stopPolling(isPaid ? 'Pembayaran selesai' : 'QRIS kadaluarsa');
                return;
            }

            // Initial check
            checkPaymentStatusNow();

            // Set up interval polling
            pollingInterval = setInterval(() => {
                checkPaymentStatusNow();
            }, pollingTimer);
        }

        // Start polling when page loads (only for unpaid pending orders)
        document.addEventListener('DOMContentLoaded', function() {
            const data = document.getElementById('payment-polling-data');
            if (data) {
                const isPaid = data.dataset.isPaid === '1';
                const isExpired = data.dataset.qrisExpired === '1';

                if (!isPaid && !isExpired) {
                    // Small delay before starting to let page fully load
                    setTimeout(startPolling, 1000);
                } else {
                    stopPolling(isPaid ? 'Pembayaran selesai' : 'QRIS kadaluarsa');
                }
            }
        });

        // Clean up on page unload
        window.addEventListener('beforeunload', function() {
            stopPolling('Halaman ditutup');
        });
    </script>
    @endpush