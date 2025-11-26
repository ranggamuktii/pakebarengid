@extends('layouts.master')

@section('content')

    <x-navbar />
    <main class="flex flex-col w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-8 mt-6 mb-16">
        {{-- Breadcrumb --}}
        <div class="flex flex-col gap-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('front.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">Beranda</a>
                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="text-gray-900 font-medium">{{ $product->name }}</span>
            </nav>
            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900">Detail Produk</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- LEFT: Hero + Paket + Mobile Duration + Benefit + Tabs --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Hero --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
                    <div class="h-64  w-full overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                        <img src="{{ Storage::url($product->thumbnail) }}"
                            class="w-full h-full object-center object-cover hover:scale-105 transition-transform duration-300"
                            alt="Foto produk">
                    </div>
                    <div class="p-6 lg:p-8 space-y-6">
                        {{-- Header tanpa rating --}}
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 rounded-xl overflow-hidden bg-white shadow-xs border border-gray-100 flex-shrink-0">
                                <img src="{{ Storage::url($product->photo) }}" class="w-full h-full object-contain"
                                    alt="Ikon produk">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h2>
                            </div>
                        </div>

                        {{-- Paket (nama paket saja) --}}
                        @php
                            $sortedPackages = ($packages ?? collect())
                                ->map(function ($p) {
                                    $min = ($p->details ?? collect())->min('price') ?? PHP_INT_MAX;
                                    return (object) [
                                        'pkg' => $p,
                                        'min' => $min,
                                        'details' => ($p->details ?? collect())->sortBy('price')->values(),
                                    ];
                                })
                                ->sortBy('min')
                                ->values();
                        @endphp

                        @if (($packages ?? collect())->isNotEmpty())
                            <form id="PackageForm" class="flex flex-col gap-4">
                                <h3 class="text-lg font-bold text-gray-900">Pilih Paket</h3>
                                <div class="grid sm:grid-cols-2 lg:grid-cols-2 gap-3">
                                    @foreach ($sortedPackages as $row)
                                        @php $pkg = $row->pkg; @endphp
                                        <label
                                            class="group relative flex items-center justify-between rounded-xl border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-xs"
                                            data-pkg-id="{{ $pkg->id }}" data-seats="{{ (int) ($pkg->seats ?? 1) }}">
                                            <div>
                                                <p class="font-medium">{{ $pkg->name }}</p>
                                                <p class="text-xs text-gray-500">Klik untuk melihat durasi</p>
                                            </div>
                                            <input type="radio" name="package_id" value="{{ $pkg->id }}"
                                                class="sr-only">
                                            <span
                                                class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-transparent group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                                        </label>
                                    @endforeach
                                </div>
                            </form>
                        @else
                            <div
                                class="flex flex-col items-center justify-center text-center py-12 px-6 border border-gray-100 bg-gray-50 rounded-2xl shadow-xs">
                                <img src="https://illustrations.popsy.co/gray/box-open.svg" alt="Tidak ada paket"
                                    class="w-32 h-32 mb-6 opacity-80" loading="lazy">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">Ups! Paket belum tersedia</h3>
                                <p class="text-gray-600 mb-4 max-w-md">Saat ini belum ada paket yang tersedia untuk produk
                                    ini. Silakan cek kembali nanti atau hubungi tim kami jika Anda membutuhkan bantuan.</p>
                                <a href="{{ route('front.index') }}"
                                    class="inline-flex items-center px-5 py-3 bg-patungan-orange text-white font-semibold rounded-xl hover:bg-orange-600 transition-all">
                                    Kembali ke Beranda
                                </a>
                            </div>
                        @endif

                        {{-- ================================================================= --}}
                        {{-- BAGIAN: PILIH DURASI (KHUSUS MOBILE) --}}
                        {{-- ================================================================= --}}
                        @if (($packages ?? collect())->isNotEmpty())
                            <div class="block lg:hidden mt-4 pt-4 border-t border-gray-100">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Pilih Durasi Berlangganan</h3>

                                {{-- Menggunakan class js-duration-form agar bisa diselect JS --}}
                                <form class="flex flex-col gap-3 js-duration-form">
                                    @foreach ($sortedPackages as $row)
                                        @php
                                            $pkg = $row->pkg;
                                            $count = $row->details->count();
                                        @endphp

                                        {{-- MODE RADIO (≤10) --}}
                                        @if ($count <= 10)
                                            @php
                                                $firstChunk = $row->details->take(4);
                                                $restChunk = $row->details->skip(4);
                                            @endphp

                                            @foreach ($firstChunk as $det)
                                                <label
                                                    class="group relative flex items-center justify-between rounded-xl border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-xs js-duration-label"
                                                    data-mode="radio" data-pkg-id="{{ $pkg->id }}"
                                                    data-type="{{ strtolower($pkg->type ?? '') }}"
                                                    data-price="{{ $det->price }}"
                                                    data-duration-value="{{ $det->duration_value }}"
                                                    data-duration-unit="{{ $det->duration_unit }}"
                                                    data-capacity="{{ (int) ($pkg->seats ?? 1) }}" style="display:none">
                                                    {{-- Badge Popular --}}
                                                    @if ((bool) ($det->is_popular ?? false))
                                                        <span
                                                            class="absolute -top-2 -left-0 z-[1] inline-flex items-center gap-1 text-[10px] font-bold px-3 py-[2px] rounded-tl-xl rounded-br-xl rounded-tr-lg bg-red-200 text-red-600 ring-1 ring-red-300 shadow-xs">🔥
                                                            Popular</span>
                                                    @endif

                                                    <div>
                                                        <p class="text-sm text-gray-600">{{ $pkg->name }}</p>
                                                        <p class="font-semibold">{{ $det->duration_value }}
                                                            {{ \App\Support\LocaleHelper::durationUnit($det->duration_unit) }}
                                                        </p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="font-semibold">
                                                            Rp {{ number_format($det->price, 0, ',', '.') }}
                                                        </p>
                                                        <input type="radio" name="package_detail_id"
                                                            value="{{ $det->id }}" class="sr-only">
                                                    </div>
                                                    <span
                                                        class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-transparent group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                                                </label>
                                            @endforeach

                                            @if ($restChunk->isNotEmpty())
                                                <details data-mode="radio" data-pkg-id="{{ $pkg->id }}"
                                                    class="rounded-xl border border-dashed border-gray-200 p-3 space-y-3"
                                                    style="display:none">
                                                    <summary class="cursor-pointer text-sm text-gray-700">Tampilkan
                                                        {{ $restChunk->count() }} durasi lainnya
                                                    </summary>
                                                    @foreach ($restChunk as $det)
                                                        <label
                                                            class="group relative flex items-center justify-between rounded-lg border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-xs js-duration-label"
                                                            data-pkg-id="{{ $pkg->id }}"
                                                            data-price="{{ $det->price }}"
                                                            data-duration-value="{{ $det->duration_value }}"
                                                            data-duration-unit="{{ $det->duration_unit }}">
                                                            {{-- Badge Popular --}}
                                                            @if ((bool) ($det->is_popular ?? false))
                                                                <span
                                                                    class="absolute -top-2 -left-0 z-[1] inline-flex items-center gap-1 text-[10px] font-bold px-3 py-[2px] rounded-tl-xl rounded-br-xl rounded-tr-lg bg-red-200 text-red-600 ring-1 ring-red-300 shadow-xs">🔥
                                                                    Popular</span>
                                                            @endif

                                                            <div>
                                                                <p class="text-sm text-gray-600">{{ $pkg->name }}</p>
                                                                <p class="font-semibold">{{ $det->duration_value }}
                                                                    {{ \App\Support\LocaleHelper::durationUnit($det->duration_unit) }}
                                                                </p>
                                                            </div>
                                                            <div class="text-right">
                                                                <p class="font-semibold">
                                                                    Rp {{ number_format($det->price, 0, ',', '.') }}
                                                                </p>
                                                                <input type="radio" name="package_detail_id"
                                                                    value="{{ $det->id }}" class="sr-only">
                                                            </div>
                                                            <span
                                                                class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-transparent group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                                                        </label>
                                                    @endforeach
                                                </details>
                                            @endif

                                            {{-- MODE SELECT (>10) --}}
                                        @else
                                            <div data-mode="select" data-pkg-id="{{ $pkg->id }}" class="space-y-2"
                                                style="display:none">
                                                <label for="duration-select-mobile-{{ $pkg->id }}"
                                                    class="text-sm text-gray-600 block">{{ $pkg->name }}</label>
                                                <select id="duration-select-mobile-{{ $pkg->id }}"
                                                    class="w-full rounded-lg border-gray-300"
                                                    data-pkg-name="{{ $pkg->name }}"
                                                    data-seats="{{ (int) ($pkg->seats ?? 1) }}">
                                                    <option value="">-- Pilih durasi --</option>
                                                    @foreach ($row->details as $det)
                                                        <option value="{{ $det->id }}"
                                                            data-price="{{ $det->price }}"
                                                            data-duration-value="{{ $det->duration_value }}"
                                                            data-duration-unit="{{ $det->duration_unit }}">
                                                            {{ $det->duration_value }}
                                                            {{ \App\Support\LocaleHelper::durationUnit($det->duration_unit) }}
                                                            — Rp
                                                            {{ number_format($det->price, 0, ',', '.') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                    @endforeach
                                </form>
                            </div>
                        @endif
                        {{-- ================================================================= --}}


                        {{-- Benefit --}}
                        <div class="space-y-4">
                            <h3 class="text-xl font-bold text-gray-900">Keunggulan {{ $product->name }}</h3>
                            <div class="grid gap-3">
                                @foreach ($product->keypoints as $k)
                                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                                        <div
                                            class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"
                                                aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <p class="text-gray-700 font-medium">{{ $k->name }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-6 lg:p-8 space-y-6">
                    <h3 class="text-xl font-bold text-gray-900">Cara Kerja Layanan</h3>
                    <ol class="space-y-4 text-gray-600">
                        <li class="flex gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                            <span class="pt-1">Tim kami membeli paket premium resmi dari penyedia layanan.</span>
                        </li>
                        <li class="flex gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                            <span class="pt-1">Akun dikonfigurasi dengan profil terpisah agar penggunaan tetap
                                aman.</span>
                        </li>
                        <li class="flex gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                            <span class="pt-1">Setiap pelanggan mendapatkan akses pribadi sesuai data yang
                                dikirim.</span>
                        </li>
                        <li class="flex gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                            <span class="pt-1">PIN dan kredensial dikirim melalui email resmi Pakebareng.</span>
                        </li>
                        <li class="flex gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                            <span class="pt-1">Tim support siap membantu jika ada kendala akses.</span>
                        </li>
                    </ol>
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-amber-600" fill="currentColor" viewBox="0 0 20 20"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <p class="text-amber-800 font-medium">
                                Garansi refund 100% jika akses tidak sesuai janji atau tim gagal mengaktifkan layanan dalam
                                waktu yang dijanjikan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="lg:sticky lg:top-40 space-y-6">
                    {{-- ================================================================= --}}
                    {{-- BAGIAN: PILIH DURASI (KHUSUS DESKTOP) --}}
                    {{-- ================================================================= --}}
                    @if (($packages ?? collect())->isNotEmpty())
                        <div class="hidden lg:block bg-white rounded-2xl shadow-xs border border-gray-100 p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Pilih Durasi Berlangganan</h3>

                            {{-- Hapus ID DurationForm, gunakan class js-duration-form --}}
                            <form method="GET" action="{{ route('front.booking', $product->slug) }}"
                                class="flex flex-col gap-3 js-duration-form">
                                @foreach ($sortedPackages as $row)
                                    @php
                                        $pkg = $row->pkg;
                                        $count = $row->details->count();
                                    @endphp

                                    {{-- MODE RADIO (≤10) --}}
                                    @if ($count <= 10)
                                        @php
                                            $firstChunk = $row->details->take(4);
                                            $restChunk = $row->details->skip(4);
                                        @endphp

                                        @foreach ($firstChunk as $det)
                                            <label
                                                class="group relative flex items-center justify-between rounded-xl border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-xs js-duration-label"
                                                data-mode="radio" data-pkg-id="{{ $pkg->id }}"
                                                data-type="{{ strtolower($pkg->type ?? '') }}"
                                                data-price="{{ $det->price }}"
                                                data-duration-value="{{ $det->duration_value }}"
                                                data-duration-unit="{{ $det->duration_unit }}"
                                                data-capacity="{{ (int) ($pkg->seats ?? 1) }}" style="display:none">
                                                {{-- Badge Popular --}}
                                                @if ((bool) ($det->is_popular ?? false))
                                                    <span
                                                        class="absolute -top-2 -left-0 z-[1] inline-flex items-center gap-1 text-[10px] font-bold px-3 py-[2px] rounded-tl-xl rounded-br-xl rounded-tr-lg bg-red-200 text-red-600 ring-1 ring-red-300 shadow-xs">🔥
                                                        Popular</span>
                                                @endif

                                                <div>
                                                    <p class="text-sm text-gray-600">{{ $pkg->name }}</p>
                                                    <p class="font-semibold">{{ $det->duration_value }}
                                                        {{ \App\Support\LocaleHelper::durationUnit($det->duration_unit) }}
                                                    </p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-semibold">
                                                        Rp {{ number_format($det->price, 0, ',', '.') }}
                                                    </p>
                                                    <input type="radio" name="package_detail_id"
                                                        value="{{ $det->id }}" class="sr-only">
                                                </div>
                                                <span
                                                    class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-transparent group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                                            </label>
                                        @endforeach

                                        @if ($restChunk->isNotEmpty())
                                            <details data-mode="radio" data-pkg-id="{{ $pkg->id }}"
                                                class="rounded-xl border border-dashed border-gray-200 p-3 space-y-3"
                                                style="display:none">
                                                <summary class="cursor-pointer text-sm text-gray-700">Tampilkan
                                                    {{ $restChunk->count() }} durasi lainnya
                                                </summary>
                                                @foreach ($restChunk as $det)
                                                    <label
                                                        class="group relative flex items-center justify-between rounded-lg border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-xs js-duration-label">
                                                        {{-- Badge Popular --}}
                                                        @if ((bool) ($det->is_popular ?? false))
                                                            <span
                                                                class="absolute -top-2 -left-0 z-[1] inline-flex items-center gap-1 text-[10px] font-bold px-3 py-[2px] rounded-tl-xl rounded-br-xl rounded-tr-lg bg-red-200 text-red-600 ring-1 ring-red-300 shadow-xs">🔥
                                                                Popular</span>
                                                        @endif

                                                        <div>
                                                            <p class="text-sm text-gray-600">{{ $pkg->name }}</p>
                                                            <p class="font-semibold">{{ $det->duration_value }}
                                                                {{ \App\Support\LocaleHelper::durationUnit($det->duration_unit) }}
                                                            </p>
                                                        </div>
                                                        <div class="text-right">
                                                            <p class="font-semibold">
                                                                Rp {{ number_format($det->price, 0, ',', '.') }}
                                                            </p>
                                                            <input type="radio" name="package_detail_id"
                                                                value="{{ $det->id }}" class="sr-only"
                                                                data-price="{{ $det->price }}"
                                                                data-duration-value="{{ $det->duration_value }}"
                                                                data-duration-unit="{{ $det->duration_unit }}">
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </details>
                                        @endif

                                        {{-- MODE SELECT (>10) --}}
                                    @else
                                        <div data-mode="select" data-pkg-id="{{ $pkg->id }}" class="space-y-2"
                                            style="display:none">
                                            <label for="duration-select-desktop-{{ $pkg->id }}"
                                                class="text-sm text-gray-600 block">{{ $pkg->name }}</label>
                                            <select id="duration-select-desktop-{{ $pkg->id }}"
                                                class="w-full rounded-lg border-gray-300"
                                                data-pkg-name="{{ $pkg->name }}"
                                                data-seats="{{ (int) ($pkg->seats ?? 1) }}">
                                                <option value="">-- Pilih durasi --</option>
                                                @foreach ($row->details as $det)
                                                    <option value="{{ $det->id }}" data-price="{{ $det->price }}"
                                                        data-duration-value="{{ $det->duration_value }}"
                                                        data-duration-unit="{{ $det->duration_unit }}">
                                                        {{ $det->duration_value }}
                                                        {{ \App\Support\LocaleHelper::durationUnit($det->duration_unit) }}
                                                        — Rp
                                                        {{ number_format($det->price, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                @endforeach
                            </form>
                        </div>
                    @endif
                    {{-- ================================================================= --}}


                    {{-- Detail Harga --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-6 hidden md:block">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Detail Harga</h3>
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Pilihan Paket</span>
                                <span class="font-semibold text-gray-900" id="selected-package">Pilih paket terlebih
                                    dahulu</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Durasi</span>
                                <span class="font-semibold text-gray-900" id="selected-duration">-</span>
                            </div>
                            <div class="flex justify-between items-center" id="row-seats" style="display:none">
                                <span class="text-gray-600">Jumlah Orang</span>
                                <span class="font-semibold text-gray-900" id="selected-seats">-</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Harga Awal</span>
                                <span class="font-semibold text-gray-900" id="base-price">Rp 0</span>
                            </div>
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-900">Total Harga</span>
                                    <span class="text-xl font-bold text-red-600" id="total-price">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <button id="order-button" disabled
                            class="w-full bg-gray-400 text-white cursor-pointer font-semibold py-4 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                            <span>Pilih Paket Terlebih Dahulu</span>
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Mobile bottom bar --}}
        <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-lg z-50">
            <div class="flex items-center justify-between gap-4">
                <div class="flex-1">
                    <p class="text-sm text-gray-600">Total Harga</p>
                    <p class="text-xl font-bold text-red-600" id="mobile-total-price">Rp 0</p>
                </div>
                <button id="mobile-order-button" disabled
                    class="bg-gray-400 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                    <span>Pilih Paket</span>
                </button>
            </div>
        </div>
        <div class="lg:hidden h-20"></div>
    </main>

    <x-footer />

@endsection

@push('after-scripts')
    <script src="{{ asset('js/nav-tab.js') }}"></script>

    <style>
        /* scrollbar tipis untuk list group */
        .js-hscroll {
            scrollbar-color: rgba(0, 0, 0, .25) transparent;
        }

        .js-hscroll::-webkit-scrollbar {
            height: 8px;
        }

        .js-hscroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .js-hscroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .2);
            border-radius: 8px;
        }
    </style>

    <script>
        (function() {
            const fmt = new Intl.NumberFormat('id-ID');
            const seatsRow = document.getElementById('row-seats');
            const seatsVal = document.getElementById('selected-seats');

            const els = {
                selectedPackage: document.getElementById('selected-package'),
                selectedDuration: document.getElementById('selected-duration'),
                basePrice: document.getElementById('base-price'),
                totalPrice: document.getElementById('total-price'),
                orderBtn: document.getElementById('order-button'),
                mobileTotal: document.getElementById('mobile-total-price'),
                mobileOrderBtn: document.getElementById('mobile-order-button'),
            };

            const rupiah = (n) => 'Rp ' + fmt.format(Number.isFinite(n) ? n : 0);

            function enableCTA() {
                if (els.orderBtn) {
                    els.orderBtn.disabled = false;
                    els.orderBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                    els.orderBtn.classList.add('bg-patungan-orange');
                    els.orderBtn.innerText = 'Pesan Sekarang';
                }
                if (els.mobileOrderBtn) {
                    els.mobileOrderBtn.disabled = false;
                    els.mobileOrderBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                    els.mobileOrderBtn.classList.add('bg-patungan-orange');
                    els.mobileOrderBtn.innerText = 'Pesan Sekarang';
                }
            }

            function mapDurationUnitToId(unit) {
                if (!unit) return '';
                const key = String(unit).toLowerCase();
                if (['day', 'days', 'hari'].includes(key)) return 'Hari';
                if (['week', 'weeks', 'minggu'].includes(key)) return 'Minggu';
                if (['month', 'months', 'bulan'].includes(key)) return 'Bulan';
                if (['year', 'years', 'tahun'].includes(key)) return 'Tahun';
                return unit;
            }

            function updatePriceUI({
                pkgName,
                durText,
                price,
                seats
            }) {
                const total = price || 0;
                if (els.selectedPackage) els.selectedPackage.textContent = pkgName || 'Pilih paket terlebih dahulu';
                if (els.selectedDuration) els.selectedDuration.textContent = durText || '-';
                if (els.basePrice) els.basePrice.textContent = rupiah(total);
                if (els.totalPrice) els.totalPrice.textContent = rupiah(total);
                if (els.mobileTotal) els.mobileTotal.textContent = rupiah(total);

                if (seatsRow && seatsVal) {
                    seatsRow.style.display = 'none';
                }
                if (price) enableCTA();
            }

            // ==========================================================
            // LOGIC UTAMA: Handle 2 Form (Mobile & Desktop)
            // ==========================================================

            const pkgLabels = Array.from(document.querySelectorAll('#PackageForm label[data-pkg-id]'));
            // Ambil semua elemen durasi (radio) dari KEDUA form (desktop & mobile)
            const durationLabels = Array.from(document.querySelectorAll('.js-duration-form .js-duration-label'));
            // Ambil semua elemen durasi (select) dari KEDUA form
            const selectWrappers = document.querySelectorAll('.js-duration-form [data-mode="select"]');

            if (!pkgLabels.length) return;

            // Fungsi untuk menampilkan opsi durasi yang relevan di KEDUA tempat
            function showDurationsFor(pkgId) {
                // 1. Radio Labels
                durationLabels.forEach(l => {
                    const match = String(l.dataset.pkgId) === String(pkgId);
                    l.style.display = match ? '' : 'none';
                    if (!match) {
                        const r = l.querySelector('input[type="radio"]');
                        if (r) r.checked = false;
                    }
                });

                // 2. Select Dropdowns
                selectWrappers.forEach(el => {
                    el.style.display = (String(el.dataset.pkgId) === String(pkgId)) ? '' : 'none';
                });
            }
            window.__showDurationsFor = showDurationsFor;

            function getPickedDetailRadio() {
                // Ambil radio yang checked di manapun ia berada (mobile atau desktop)
                return document.querySelector('input[name="package_detail_id"]:checked');
            }

            function navigateToBooking() {
                const picked = getPickedDetailRadio();
                if (!picked) return;
                const baseHref = "{{ route('front.booking', $product->slug) }}";
                const url = new URL(baseHref, window.location.origin);
                url.searchParams.set('package_detail_id', picked.value);
                window.location.href = url.toString();
            }

            // --- Handler Klik Paket ---
            pkgLabels.forEach(lbl => {
                const radio = lbl.querySelector('input[type="radio"]');
                const pkgId = lbl.dataset.pkgId;
                const seats = parseInt(lbl.dataset.seats || '1', 10);
                const pkgName = (lbl.querySelector('.font-medium')?.textContent || '').trim();

                const onPick = () => {
                    if (radio) radio.checked = true;
                    // Reset UI
                    updatePriceUI({
                        pkgName,
                        durText: '-',
                        price: 0,
                        seats
                    });
                    // Tampilkan opsi durasi di mobile dan desktop
                    showDurationsFor(pkgId);
                };

                lbl.addEventListener('click', onPick);
                if (radio) radio.addEventListener('change', onPick);
            });

            // --- Handler Klik Durasi (Radio) ---
            durationLabels.forEach(lbl => {
                const radio = lbl.querySelector('input[type="radio"]');
                const apply = () => {
                    const price = parseInt(lbl.dataset.price || '0', 10);
                    const durVal = lbl.dataset.durationValue || '';
                    const rawUnit = lbl.dataset.durationUnit || '';
                    const unitId = mapDurationUnitToId(rawUnit);
                    const durTxt = (durVal + ' ' + (unitId || rawUnit)).trim();

                    const currentPkgId = lbl.dataset.pkgId;
                    const currentPkgLabel = pkgLabels.find(p => String(p.dataset.pkgId) === String(
                        currentPkgId));
                    const pkgName = (currentPkgLabel?.querySelector('.font-medium')?.textContent || '')
                        .trim();
                    const seats = parseInt(currentPkgLabel?.dataset.seats || '1', 10);

                    updatePriceUI({
                        pkgName,
                        durText: durTxt,
                        price,
                        seats
                    });

                    // SINKRONISASI: Jika user klik di mobile, radio di desktop (yang hidden) juga harus ke-check
                    // agar logic form konsisten.
                    if (radio) {
                        const val = radio.value;
                        const allRadiosWithSameValue = document.querySelectorAll(
                            `input[name="package_detail_id"][value="${val}"]`);
                        allRadiosWithSameValue.forEach(r => r.checked = true);
                    }
                };

                lbl.addEventListener('click', () => {
                    if (radio) radio.checked = true;
                    apply();
                });
                if (radio) radio.addEventListener('change', apply);
            });

            if (els.orderBtn) els.orderBtn.addEventListener('click', navigateToBooking);
            if (els.mobileOrderBtn) els.mobileOrderBtn.addEventListener('click', navigateToBooking);

            // Auto pilih paket pertama agar UI langsung terisi
            const firstPkg = pkgLabels[0];
            if (firstPkg) firstPkg.click();
        })();
    </script>

    <script>
        (function() {
            // Ambil select dari kedua form (class .js-duration-form)
            const selBlocks = Array.from(document.querySelectorAll('.js-duration-form [data-mode="select"] select'));
            const fmt = new Intl.NumberFormat('id-ID');
            const els = {
                selectedPackage: document.getElementById('selected-package'),
                selectedDuration: document.getElementById('selected-duration'),
                basePrice: document.getElementById('base-price'),
                totalPrice: document.getElementById('total-price'),
                mobileTotal: document.getElementById('mobile-total-price'),
                orderBtn: document.getElementById('order-button'),
                mobileOrderBtn: document.getElementById('mobile-order-button'),
            };
            const rupiah = (n) => 'Rp ' + fmt.format(Number.isFinite(n) ? n : 0);

            function mapDurationUnitToId(unit) {
                if (!unit) return '';
                const key = String(unit).toLowerCase();
                if (['day', 'days', 'hari'].includes(key)) return 'Hari';
                if (['week', 'weeks', 'minggu'].includes(key)) return 'Minggu';
                if (['month', 'months', 'bulan'].includes(key)) return 'Bulan';
                if (['year', 'years', 'tahun'].includes(key)) return 'Tahun';
                return unit;
            }

            function enableCTA() {
                if (els.orderBtn) {
                    els.orderBtn.disabled = false;
                    els.orderBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                    els.orderBtn.classList.add('bg-patungan-orange');
                    els.orderBtn.innerText = 'Pesan Sekarang';
                }
                if (els.mobileOrderBtn) {
                    els.mobileOrderBtn.disabled = false;
                    els.mobileOrderBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                    els.mobileOrderBtn.classList.add('bg-patungan-orange');
                    els.mobileOrderBtn.innerText = 'Pesan Sekarang';
                }
            }

            selBlocks.forEach(sel => {
                sel.addEventListener('change', () => {
                    const opt = sel.options[sel.selectedIndex];
                    if (!opt || !opt.value) return;

                    const price = parseInt(opt.dataset.price || '0', 10);
                    const durVal = opt.dataset.durationValue || '';
                    const rawUnit = opt.dataset.durationUnit || '';
                    const unitId = mapDurationUnitToId(rawUnit);
                    const durTxt = (durVal + ' ' + (unitId || rawUnit)).trim();
                    const pkgName = sel.dataset.pkgName || '';
                    const seats = parseInt(sel.dataset.seats || '1', 10);

                    if (els.selectedPackage) els.selectedPackage.textContent = pkgName ||
                        'Pilih paket terlebih dahulu';
                    if (els.selectedDuration) els.selectedDuration.textContent = durTxt || '-';
                    if (els.basePrice) els.basePrice.textContent = rupiah(price);
                    if (els.totalPrice) els.totalPrice.textContent = rupiah(price);
                    if (els.mobileTotal) els.mobileTotal.textContent = rupiah(price);
                    enableCTA();

                    // SINKRONISASI: Centang radio hidden yang sesuai di seluruh dokumen
                    // (Baik di form mobile maupun desktop)
                    const val = sel.value;
                    const radios = document.querySelectorAll(
                        `input[name="package_detail_id"][value="${val}"]`);
                    radios.forEach(r => r.checked = true);
                });
            });
        })();
    </script>
@endpush
