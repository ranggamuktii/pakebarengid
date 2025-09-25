@extends('layouts.master')

@section('content')

<x-navbar />
<main class="flex flex-col w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-8 mt-6 mb-16">
    {{-- Breadcrumb --}}
    <div class="flex flex-col gap-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('front.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $product->name }}</span>
        </nav>
        <h1 class="text-3xl lg:text-4xl font-bold text-gray-900">Product Details</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- LEFT: Hero + Paket + Benefit + Tabs --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Hero --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-64 w-full overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                    <img src="{{ Storage::url($product->thumbnail) }}"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                        alt="Product thumbnail">
                </div>
                <div class="p-6 lg:p-8 space-y-6">
                    {{-- Header tanpa rating --}}
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-white shadow-sm border border-gray-100 flex-shrink-0">
                            <img src="{{ Storage::url($product->photo) }}"
                                class="w-full h-full object-contain"
                                alt="Product icon">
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
                    return (object)[
                    'pkg' => $p,
                    'min' => $min,
                    'details' => ($p->details ?? collect())->sortBy('price')->values(),
                    ];
                    })
                    ->sortBy('min')
                    ->values();
                    @endphp

                    @if(($packages ?? collect())->isNotEmpty())
                    <form id="PackageForm" class="flex flex-col gap-4">
                        <h3 class="text-lg font-bold text-gray-900">Pilih Paket</h3>
                        <div class="grid sm:grid-cols-2 lg:grid-cols-2 gap-3">
                            @foreach ($sortedPackages as $row)
                            @php
                            $pkg = $row->pkg;
                            @endphp
                            <label
                                class="group relative flex items-center justify-between rounded-2xl border p-4 cursor-pointer transition-transform duration-150 ease-out border-patungan-border bg-white hover:scale-[1.015] hover:shadow-lg hover:ring-1 hover:ring-patungan-green/30"
                                data-pkg-id="{{ $pkg->id }}"
                                data-seats="{{ (int) ($pkg->seats ?? 1) }}">
                                <div class="pr-3">
                                    <p class="font-medium">{{ $pkg->name }}</p>
                                </div>
                                <input type="radio" name="package_id" value="{{ $pkg->id }}" class="sr-only">
                                <span class="pointer-events-none absolute inset-0 rounded-2xl ring-2 ring-transparent group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                            </label>
                            @endforeach
                        </div>
                    </form>
                    @else
                    <div class="flex flex-col items-center justify-center text-center py-12 px-6 border border-gray-100 bg-gray-50 rounded-2xl shadow-sm">
                        <img src="https://illustrations.popsy.co/gray/box-open.svg" alt="No packages" class="w-32 h-32 mb-6 opacity-80" loading="lazy">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Oops! Paket belum tersedia</h3>
                        <p class="text-gray-600 mb-4 max-w-md">Saat ini belum ada paket yang tersedia untuk produk ini. Silakan cek kembali nanti atau hubungi tim kami jika Anda membutuhkan bantuan.</p>
                        <a href="{{ route('front.index') }}" class="inline-flex items-center px-5 py-3 bg-patungan-orange text-white font-semibold rounded-xl hover:bg-orange-600 transition-all">
                            Kembali ke Beranda
                        </a>
                    </div>
                    @endif

                    {{-- Benefit --}}
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold text-gray-900">Benefit {{ $product->name }}</h3>
                        <div class="grid gap-3">
                            @foreach ($product->keypoints as $k)
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-700 font-medium">{{ $k->name }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabs: Informasi & Group Patungan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex bg-gray-100 rounded-xl p-1 mb-6">
                    <label class="tab-link flex-1 flex justify-center items-center rounded-lg py-3 px-4 text-gray-600 transition-all duration-200 cursor-pointer has-[:checked]:bg-white has-[:checked]:text-gray-900 has-[:checked]:shadow-sm" data-target-tab="#Informasi-Tab">
                        <span class="font-semibold">Informasi</span>
                        <input type="radio" name="tab" class="hidden" checked>
                    </label>
                    <label class="tab-link flex-1 flex justify-center items-center rounded-lg py-3 px-4 text-gray-600 transition-all duration-200 cursor-pointer has-[:checked]:bg-white has-[:checked]:text-gray-900 has-[:checked]:shadow-sm" data-target-tab="#Group-Patungan-Tab">
                        <span class="font-semibold">Group Patungan</span>
                        <input type="radio" name="tab" class="hidden">
                    </label>
                </div>

                <div class="flex">
                    {{-- Tab Informasi --}}
                    <div id="Informasi-Tab" class="tab-content space-y-6">
                        <ol class="space-y-4 text-gray-600">
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                                <span class="pt-1">Ipsum membuat akun & membeli paket Premium Netflix.</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                                <span class="pt-1">Dalam 1 akun dibuat 4 profil terpisah.</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                                <span class="pt-1">Setiap profil disesuaikan dengan nama member.</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                                <span class="pt-1">Masing-masing profil memiliki PIN berbeda.</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                                <span class="pt-1">Akun hanya dibagikan untuk 4 member per grup.</span>
                            </li>
                        </ol>
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <div class="flex gap-3">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <p class="text-red-700 font-medium">
                                    Saldo akan direfund jika jumlah orang tidak terpenuhi dalam waktu yang ditentukan.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Tab Group Patungan --}}
                    <div id="Group-Patungan-Tab" class="tab-content hidden w-full">
                        @foreach ($sortedPackages as $row)
                        @php
                        $pkg = $row->pkg;
                        $groups = $groupsByPackage[$pkg->id] ?? [];
                        @endphp

                        <section class="space-y-3" data-group-wrap data-pkg-id="{{ $pkg->id }}" style="display:none">
                            <!-- <h4 class="text-base lg:text-lg font-bold">{{ $pkg->name }} — Group Tersedia</h4> -->

                            @if(empty($groups))
                            <div class="w-full rounded-xl border border-gray-100 bg-gray-50 p-4">
                                <p class="text-gray-700 text-sm">Belum ada group untuk paket ini.</p>
                            </div>
                            @else
                            <div class="relative">
                                {{-- Controls (optional, non-intrusive) --}}
                                <button type="button"
                                    class="js-scroll-left hidden md:flex absolute -left-2 top-1/2 -translate-y-1/2 z-10 h-9 w-9 rounded-full bg-white/90 shadow border border-gray-200 items-center justify-center"
                                    aria-label="Scroll kiri">
                                    <svg class="h-4 w-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 15.707a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414l5-5a1 1 0 011.414 1.414L8.414 10l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button type="button"
                                    class="js-scroll-right hidden md:flex absolute -right-2 top-1/2 -translate-y-1/2 z-10 h-9 w-9 rounded-full bg-white/90 shadow border border-gray-200 items-center justify-center"
                                    aria-label="Scroll kanan">
                                    <svg class="h-4 w-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 4.293a1 1 0 011.414 0L14 9.586l-5.293 5.293a1 1 0 01-1.414-1.414L11.172 10 7.293 6.121a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>

                                {{-- H-Scroll container --}}
                                <div class="js-hscroll flex gap-3 overflow-x-auto snap-x snap-mandatory pb-2 -mx-2 px-2 scroll-smooth"
                                    style="scrollbar-width: thin;">
                                    @foreach ($groups as $g)
                                    @php
                                    $participants = ($g['participants'] ?? null) instanceof \Illuminate\Support\Collection
                                    ? $g['participants']
                                    : collect($g['participants'] ?? []);
                                    $count = $participants->count();
                                    if ($count === 0) {
                                    $count = (int)($g['participant_count'] ?? 0);
                                    }
                                    $cap = (int)($g['max_capacity'] ?? 0);
                                    $remaining = max(0, $cap - $count);
                                    @endphp

                                    {{-- Card diperkecil, fixed width, snap-start, tidak membesar ke bawah --}}
                                    <div class="group-card flex-none w-72 md:w-80 snap-start rounded-2xl overflow-hidden border border-gray-100 bg-white">
                                        <div class="relative text-center px-4 pt-6 pb-12 -mb-6 bg-[linear-gradient(113.19deg,#E25520_0%,#A83279_100.41%)]">
                                            <img src="{{ asset('assets/images/backgrounds/header-lines-bg-small.svg') }}"
                                                class="absolute inset-0 w-full h-full object-cover object-top opacity-70" alt="background">
                                            <div class="relative">
                                                <p class="font-semibold text-sm text-[#E2B9BB]">Group ID</p>
                                                <p class="font-bold text-2xl leading-7 text-white tracking-wide">{{ $g['id'] }}</p>
                                            </div>
                                        </div>

                                        <div class="relative rounded-2xl p-5 bg-white">
                                            <h2 class="font-bold text-base">Member {{ $count }}/{{ $cap }}</h2>
                                            <hr class="my-3 border-patungan-border">

                                            <div class="flex flex-col gap-4">
                                                @if($participants->isNotEmpty())
                                                @foreach ($participants as $p)
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 rounded-full overflow-hidden shrink-0">
                                                        <img src="{{ asset('assets/images/icons/member.svg') }}"
                                                            class="w-full h-full object-cover" alt="icon">
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="font-semibold text-sm truncate">{{ $p->name ?? 'Member' }}</p>
                                                        <p class="text-xs font-medium text-patungan-grey">
                                                            Joined {{ optional($p->created_at)->format('D, d M Y') }}
                                                        </p>
                                                    </div>
                                                </div>
                                                @endforeach
                                                @endif

                                                @for ($i = 0; $i < $remaining; $i++)
                                                    <div class="flex items-center gap-3" style="animation: pulseSoft 2.4s ease-in-out infinite;">
                                                    <div class="w-10 h-10 rounded-full overflow-hidden shrink-0">
                                                        <img src="{{ asset('assets/images/icons/waiting-member.svg') }}"
                                                            class="w-full h-full object-cover" alt="icon">
                                                    </div>
                                                    <p class="text-sm font-medium italic text-patungan-grey">Waiting someone...</p>
                                            </div>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                    </div>
                    @endif
                    </section>

                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: Sidebar --}}
    <aside class="lg:col-span-1">
        <div class="lg:sticky lg:top-26 space-y-6">
            {{-- Pilih Durasi Berlangganan --}}
            @if(($packages ?? collect())->isNotEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Pilih Durasi Berlangganan</h3>

                <form id="DurationForm" method="GET" action="{{ route('front.booking', $product->slug) }}" class="flex flex-col gap-3">
                    @foreach ($sortedPackages as $row)
                    @php
                    $pkg = $row->pkg;
                    $count = $row->details->count();
                    @endphp

                    {{-- MODE RADIO (≤10) --}}
                    @if($count <= 10)
                        @php
                        $firstChunk=$row->details->take(4);
                        $restChunk = $row->details->skip(4);
                        @endphp

                        @foreach ($firstChunk as $det)
                        <label
                            class="group relative flex items-center justify-between rounded-xl border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-sm"
                            data-mode="radio"
                            data-pkg-id="{{ $pkg->id }}"
                            data-price="{{ $det->price }}"
                            data-duration-value="{{ $det->duration_value }}"
                            data-duration-unit="{{ $det->duration_unit }}"
                            data-capacity="{{ (int) ($pkg->seats ?? 1) }}"
                            style="display:none">
                            <div>
                                <p class="text-sm text-gray-600">{{ $pkg->name }}</p>
                                <p class="font-semibold">{{ $det->duration_value }} {{ $det->duration_unit }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">
                                    Rp {{ number_format($det->price, 0, ',', '.') }}
                                    @if(($pkg->name ?? '') === 'Sharing Pakebareng')
                                    <span class="text-xs text-gray-500">/orang</span>
                                    @endif
                                </p>
                                <input type="radio" name="package_detail_id" value="{{ $det->id }}" class="sr-only">
                            </div>
                            <span class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-transparent group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                        </label>
                        @endforeach

                        @if($restChunk->isNotEmpty())
                        <details data-mode="radio" data-pkg-id="{{ $pkg->id }}" class="rounded-xl border border-dashed border-gray-200 p-3 space-y-3" style="display:none">
                            <summary class="cursor-pointer text-sm text-gray-700">Tampilkan {{ $restChunk->count() }} durasi lainnya</summary>
                            @foreach ($restChunk as $det)
                            <label class="group relative flex items-center justify-between rounded-lg border p-3 cursor-pointer transition-all duration-150 border-gray-200 bg-white hover:shadow-sm">
                                <div>
                                    <p class="text-sm text-gray-600">{{ $pkg->name }}</p>
                                    <p class="font-semibold">{{ $det->duration_value }} {{ $det->duration_unit }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold">
                                        Rp {{ number_format($det->price, 0, ',', '.') }}
                                        @if(($pkg->name ?? '') === 'Sharing Pakebareng')
                                        <span class="text-xs text-gray-500">/orang</span>
                                        @endif
                                    </p>
                                    <input type="radio" name="package_detail_id" value="{{ $det->id }}" class="sr-only"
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
                        <div data-mode="select" data-pkg-id="{{ $pkg->id }}" class="space-y-2" style="display:none">
                            <label for="duration-select-{{ $pkg->id }}" class="text-sm text-gray-600 block">{{ $pkg->name }}</label>
                            <select id="duration-select-{{ $pkg->id }}" class="w-full rounded-lg border-gray-300"
                                data-pkg-name="{{ $pkg->name }}"
                                data-seats="{{ (int) ($pkg->seats ?? 1) }}">
                                <option value="">-- Pilih durasi --</option>
                                @foreach ($row->details as $det)
                                <option value="{{ $det->id }}"
                                    data-price="{{ $det->price }}"
                                    data-duration-value="{{ $det->duration_value }}"
                                    data-duration-unit="{{ $det->duration_unit }}">
                                    {{ $det->duration_value }} {{ $det->duration_unit }} — Rp {{ number_format($det->price, 0, ',', '.') }}
                                    @if(($pkg->name ?? '') === 'Sharing Pakebareng') (per orang) @endif
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        @endforeach
                </form>
            </div>
            @endif

            {{-- Detail Harga --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Detail Harga</h3>
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Pilihan Paket</span>
                        <span class="font-semibold text-gray-900" id="selected-package">Pilih paket terlebih dahulu</span>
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

                <button id="order-button"
                    disabled
                    class="w-full bg-gray-400 text-white cursor-pointer font-semibold py-4 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                    <span>Pilih Paket Terlebih Dahulu</span>
                </button>
            </div>
        </div>
    </aside>
    </div>

    {{-- Mobile bottom bar --}}
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-lg z-50">
        <div class="flex items-center justify-between gap-4">
            <div class="flex-1">
                <p class="text-sm text-gray-600">Total Price</p>
                <p class="text-xl font-bold text-red-600" id="mobile-total-price">Rp 0</p>
            </div>
            <button id="mobile-order-button"
                disabled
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

{{-- SCRIPT ASLI (dipertahankan) --}}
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

        const pkgLabels = Array.from(document.querySelectorAll('#PackageForm label[data-pkg-id]'));
        const durationLabels = Array.from(document.querySelectorAll('#DurationForm label[data-pkg-id]'));
        const durationForm = document.getElementById('DurationForm');

        if (!pkgLabels.length) return;

        function rupiah(n) {
            return 'Rp ' + fmt.format(Number.isFinite(n) ? n : 0);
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

        function updatePriceUI({
            pkgName,
            durText,
            price,
            seats
        }) {
            const total = price;
            if (els.selectedPackage) els.selectedPackage.textContent = pkgName || 'Pilih paket terlebih dahulu';
            if (els.selectedDuration) els.selectedDuration.textContent = durText || '-';
            if (els.basePrice) els.basePrice.textContent = rupiah(price || 0);
            if (els.totalPrice) els.totalPrice.textContent = rupiah(total || 0);
            if (els.mobileTotal) els.mobileTotal.textContent = rupiah(total || 0);

            if (seatsRow && seatsVal) {
                if ((pkgName || '').trim() === 'Sharing Pakebareng') {
                    seatsVal.textContent = String(seats ?? 1);
                    seatsRow.style.display = '';
                } else {
                    seatsRow.style.display = 'none';
                }
            }
            if (price) enableCTA();
        }

        function showDurationsFor(pkgId) {
            durationLabels.forEach(l => {
                l.style.display = (String(l.dataset.pkgId) === String(pkgId)) ? '' : 'none';
                if (String(l.dataset.pkgId) !== String(pkgId)) {
                    const r = l.querySelector('input[type="radio"]');
                    if (r) r.checked = false;
                }
            });
        }
        window.__showDurationsFor = showDurationsFor;

        function getPickedDetailRadio() {
            return durationForm ? durationForm.querySelector('input[name="package_detail_id"]:checked') : null;
        }

        function navigateToBooking() {
            const picked = getPickedDetailRadio();
            if (!picked) return;
            const baseHref = "{{ route('front.booking', $product->slug) }}";
            const url = new URL(baseHref, window.location.origin);
            url.searchParams.set('package_detail_id', picked.value);
            window.location.href = url.toString();
        }

        pkgLabels.forEach(lbl => {
            const radio = lbl.querySelector('input[type="radio"]');
            const pkgId = lbl.dataset.pkgId;
            const seats = parseInt(lbl.dataset.seats || '1', 10);
            const pkgName = (lbl.querySelector('.font-medium')?.textContent || '').trim();

            const onPick = () => {
                if (radio) radio.checked = true;
                updatePriceUI({
                    pkgName,
                    durText: '-',
                    price: 0,
                    seats
                });
                showDurationsFor(pkgId);
            };

            lbl.addEventListener('click', onPick);
            if (radio) radio.addEventListener('change', onPick);
        });

        durationLabels.forEach(lbl => {
            const radio = lbl.querySelector('input[type="radio"]');

            const apply = () => {
                const price = parseInt(lbl.dataset.price || '0', 10);
                const durVal = lbl.dataset.durationValue || '';
                const durUnit = lbl.dataset.durationUnit || '';
                const durText = `${durVal} ${durUnit}`.trim();

                const currentPkgId = lbl.dataset.pkgId;
                const currentPkgLabel = pkgLabels.find(p => String(p.dataset.pkgId) === String(currentPkgId));
                const pkgName = (currentPkgLabel?.querySelector('.font-medium')?.textContent || '').trim();
                const seats = parseInt(currentPkgLabel?.dataset.seats || '1', 10);

                updatePriceUI({
                    pkgName,
                    durText,
                    price,
                    seats
                });
            };

            lbl.addEventListener('click', () => {
                if (radio) radio.checked = true;
                apply();
            });
            if (radio) radio.addEventListener('change', apply);
        });

        if (els.orderBtn) els.orderBtn.addEventListener('click', navigateToBooking);
        if (els.mobileOrderBtn) els.mobileOrderBtn.addEventListener('click', navigateToBooking);

        const firstPkg = pkgLabels[0];
        if (firstPkg) firstPkg.click();
    })();
</script>

{{-- SCRIPT TAMBAHAN KECIL: toggle select/radio + auto-scroll sharing --}}
<script>
    (function() {
        const groupTabLabel = document.querySelector('[data-target-tab="#Group-Patungan-Tab"]');
        const groupTab = document.getElementById('Group-Patungan-Tab');

        const originalShowDurationsFor = window.__showDurationsFor || function() {};
        window.showDurationsFor = function(pkgId) {
            originalShowDurationsFor(pkgId);
            const radios = document.querySelectorAll('#DurationForm [data-mode="radio"]');
            const selects = document.querySelectorAll('#DurationForm [data-mode="select"]');
            radios.forEach(el => {
                el.style.display = (String(el.dataset.pkgId) === String(pkgId)) ? '' : 'none';
            });
            selects.forEach(el => {
                el.style.display = (String(el.dataset.pkgId) === String(pkgId)) ? '' : 'none';
            });
        };

        const pkgLabels = Array.from(document.querySelectorAll('#PackageForm label[data-pkg-id]'));
        const groupWraps = Array.from(document.querySelectorAll('[data-group-wrap]'));

        pkgLabels.forEach(lbl => {
            lbl.addEventListener('click', () => {
                const pkgId = lbl.dataset.pkgId;
                groupWraps.forEach(wrap => {
                    wrap.style.display = (String(wrap.dataset.pkgId) === String(pkgId)) ? '' : 'none';
                });

                const pkgName = (lbl.querySelector('.font-medium')?.textContent || '').trim();
                if (pkgName === 'Sharing Pakebareng' && groupTabLabel && groupTab) {
                    const input = groupTabLabel.querySelector('input[type="radio"]');
                    if (input) {
                        input.checked = true;
                    }
                    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
                    groupTab.classList.remove('hidden');
                    groupTab.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        const selBlocks = Array.from(document.querySelectorAll('#DurationForm [data-mode="select"] select'));
        const els = {
            selectedPackage: document.getElementById('selected-package'),
            selectedDuration: document.getElementById('selected-duration'),
            basePrice: document.getElementById('base-price'),
            totalPrice: document.getElementById('total-price'),
            mobileTotal: document.getElementById('mobile-total-price'),
            orderBtn: document.getElementById('order-button'),
            mobileOrderBtn: document.getElementById('mobile-order-button'),
        };
        const fmt = new Intl.NumberFormat('id-ID');
        const rupiah = n => 'Rp ' + fmt.format(Number.isFinite(n) ? n : 0);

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
                const durUnit = opt.dataset.durationUnit || '';
                const durText = `${durVal} ${durUnit}`.trim();
                const pkgName = sel.dataset.pkgName || '';
                const seats = parseInt(sel.dataset.seats || '1', 10);

                if (els.selectedPackage) els.selectedPackage.textContent = pkgName || 'Pilih paket terlebih dahulu';
                if (els.selectedDuration) els.selectedDuration.textContent = durText || '-';
                if (els.basePrice) els.basePrice.textContent = rupiah(price);
                if (els.totalPrice) els.totalPrice.textContent = rupiah(price);
                if (els.mobileTotal) els.mobileTotal.textContent = rupiah(price);
                enableCTA();

                // simpan ke radio hidden agar tombol order bekerja
                let hidden = document.querySelector('#DurationForm input[type="radio"][name="package_detail_id"][value="' + opt.value + '"]');
                if (!hidden) {
                    hidden = document.createElement('input');
                    hidden.type = 'radio';
                    hidden.name = 'package_detail_id';
                    hidden.value = opt.value;
                    hidden.checked = true;
                    hidden.className = 'sr-only';
                    document.getElementById('DurationForm').appendChild(hidden);
                } else {
                    hidden.checked = true;
                }
            });
        });
    })();
</script>

<script>
    (function() {
        document.querySelectorAll('[data-group-wrap]').forEach(function(section) {
            const scroller = section.querySelector('.js-hscroll');
            const leftBtn = section.querySelector('.js-scroll-left');
            const rightBtn = section.querySelector('.js-scroll-right');
            if (!scroller) return;

            const step = () => Math.max(scroller.clientWidth * 0.9, 240);

            leftBtn && leftBtn.addEventListener('click', () => scroller.scrollBy({
                left: -step(),
                behavior: 'smooth'
            }));
            rightBtn && rightBtn.addEventListener('click', () => scroller.scrollBy({
                left: step(),
                behavior: 'smooth'
            }));
        });
    })();
</script>

@endpush