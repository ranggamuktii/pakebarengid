@extends('layouts.master')

@php
$pageTitle = 'Semua Produk Akun Sharing & Patungan Premium Murah | Pakebareng';
$pageDescription = 'Jelajahi katalog lengkap akun sharing dan patungan premium: Netflix murah, Spotify Premium, YouTube Premium, Disney+, Viu, Canva Pro, dan banyak lagi. Hemat hingga 70% dengan sistem patungan aman di Pakebareng.';
@endphp

@section('content')
<x-navbar :promoCoupon="$promoCoupon" />

{{-- Hero Section --}}
<header class="flex flex-col items-center w-full max-w-[1280px] mx-auto px-6 pb-8 pt-16 sm:pt-20 md:px-16 md:pb-12 md:pt-[25px]">
    <h1 class="font-Grifter text-2xl sm:text-3xl md:text-6xl text-center mt-4 md:mt-[42px] leading-tight md:leading-[60px]">
        Semua Layanan <span class="text-patungan-primary">Akun Sharing</span> Premium
    </h1>
    <p class="text-md md:text-lg text-center mt-2 md:max-w-[70%] text-patungan-grey font-medium">
        Pilih paket <strong>patungan</strong> dan <strong>akun sharing premium</strong> yang sesuai kebutuhanmu. Hemat hingga 70%!
    </p>

    {{-- SEO Hidden Content for Better Indexing --}}
    <div class="sr-only" aria-hidden="true">
        <h2>Katalog Lengkap Akun Sharing dan Patungan Premium Murah</h2>
        <p>Daftar produk akun sharing: Netflix murah, Spotify Premium murah, YouTube Premium murah, Disney+ Hotstar murah, Viu Premium, Canva Pro, Grammarly Premium, Apple Music, Amazon Prime Video, HBO GO, WeTV, iQIYI, dan layanan premium lainnya dengan sistem patungan aman.</p>
        <p>Keyword: akun sharing netflix, akun sharing spotify, patungan netflix murah, patungan spotify premium, beli akun premium murah, langganan netflix murah, langganan spotify murah, share akun premium, subscription sharing indonesia</p>
    </div>
</header>

{{-- Main Content --}}
<section class="w-full bg-gray-50/50 py-12 md:py-16">
    <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">

        {{-- MOBILE: Filter Sidebar (overlay) --}}
        <aside id="filter-sidebar" class="md:hidden w-full fixed inset-0 z-50">
            {{-- Backdrop --}}
            <div id="filter-sidebar-backdrop" class="absolute inset-0 bg-black/50 opacity-0 pointer-events-none transition-opacity duration-300"></div>

            {{-- Sidebar Content --}}
            <div id="filter-sidebar-panel" class="bg-white w-[85%] max-w-sm h-full overflow-y-auto rounded-r-3xl p-5 shadow-lg relative -translate-x-full transition-transform duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-Grifter font-bold text-xl">Filter &amp; Urutkan</h2>
                    <button
                        id="close-filter-btn"
                        type="button"
                        class="p-2 hover:bg-gray-100 rounded-full transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- MOBILE FILTER FORM (ISI SAMA DENGAN DESKTOP) --}}
                <form id="filter-form-mobile" method="GET" action="{{ route('products.index') }}" class="space-y-6">
                    {{-- Search --}}
                    <div class="space-y-3">
                        <label class="font-semibold text-base block">Cari Produk</label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Ketik nama produk..."
                            class="w-full px-4 py-2.5 border border-patungan-border rounded-full focus:ring-2 focus:ring-patungan-orange focus:border-patungan-orange transition-all duration-300" />
                    </div>

                    {{-- Platform --}}
                    <div class="space-y-3">
                        <label class="font-semibold text-base block">Platform</label>
                        <div class="space-y-2 max-h-[260px] overflow-y-auto pr-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input
                                    type="radio"
                                    name="platform"
                                    value="all"
                                    {{ request('platform', 'all') === 'all' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                <span class="text-sm group-hover:text-patungan-orange transition-colors">Semua Aplikasi</span>
                            </label>

                            @foreach($platforms as $platform)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input
                                    type="radio"
                                    name="platform"
                                    value="{{ strtolower($platform->name) }}"
                                    {{ request('platform') === strtolower($platform->name) ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                <span class="text-sm group-hover:text-patungan-orange transition-colors">{{ $platform->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        <button
                            type="button"
                            class="text-xs text-patungan-orange font-semibold hover:underline">
                            Lihat Semua (32)
                        </button>
                    </div>

                    {{-- Best Seller --}}
                    <div class="space-y-3">
                        <label class="font-semibold text-base block">Best Seller</label>
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input
                                type="checkbox"
                                name="best_seller"
                                value="1"
                                {{ request('best_seller') ? 'checked' : '' }}
                                class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                            <span class="text-sm group-hover:text-patungan-orange transition-colors">Tampilkan hanya produk Best Seller</span>
                        </label>
                    </div>

                    {{-- Status --}}
                    <div class="space-y-3">
                        <label class="font-semibold text-base block">Status</label>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input
                                    type="radio"
                                    name="status"
                                    value="all"
                                    {{ request('status', 'all') === 'all' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                <span class="text-sm group-hover:text-patungan-orange transition-colors">Semua</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input
                                    type="radio"
                                    name="status"
                                    value="tersedia"
                                    {{ request('status') === 'tersedia' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                <span class="text-sm group-hover:text-patungan-orange transition-colors">Tersedia</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input
                                    type="radio"
                                    name="status"
                                    value="habis"
                                    {{ request('status') === 'habis' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                <span class="text-sm group-hover:text-patungan-orange transition-colors">Habis</span>
                            </label>
                        </div>
                    </div>

                    {{-- Tipe Langganan --}}
                    <div class="space-y-3">
                        <label class="font-semibold text-base block flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                            </svg>
                            Tipe Langganan
                        </label>
                        <div class="space-y-2 max-h-[260px] overflow-y-auto pr-2 text-sm">
                            @php
                            $subscriptionType = request('subscription_type', 'all');
                            @endphp

                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="all"
                                    {{ $subscriptionType === 'all' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Semua</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="private"
                                    {{ $subscriptionType === 'private' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Private</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="sharing"
                                    {{ $subscriptionType === 'sharing' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Sharing</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="sharing_1p1u"
                                    {{ $subscriptionType === 'sharing_1p1u' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Sharing 1P1U</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="sharing_1p2u"
                                    {{ $subscriptionType === 'sharing_1p2u' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Sharing 1P2U</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="invite"
                                    {{ $subscriptionType === 'invite' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Invite</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="family_plan_head"
                                    {{ $subscriptionType === 'family_plan_head' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Family Plan Head</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="family_plan_invite"
                                    {{ $subscriptionType === 'family_plan_invite' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Family Plan Invite</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="head"
                                    {{ $subscriptionType === 'head' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Head</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="admin"
                                    {{ $subscriptionType === 'admin' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Admin</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="subscription_type" value="key_code"
                                    {{ $subscriptionType === 'key_code' ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                <span class="group-hover:text-patungan-orange transition-colors">Key / Code</span>
                            </label>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="pt-4 border-t border-patungan-border space-y-3">
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center rounded-full h-12 px-6 gap-2 bg-patungan-orange text-white font-semibold text-base hover:bg-patungan-orange/90 transition-all duration-300">
                            Terapkan Filter
                        </button>
                        <a
                            href="{{ route('products.index') }}"
                            class="w-full flex items-center justify-center rounded-full h-12 px-6 gap-2 bg-white border border-patungan-border text-patungan-grey font-semibold text-base hover:bg-gray-50 transition-all duration-300">
                            Reset Filter
                        </a>
                    </div>
                </form>
            </div>
        </aside>

        {{-- DESKTOP + CONTENT WRAPPER --}}
        <div class="flex flex-col md:flex-row gap-8">

            {{-- DESKTOP: Sidebar Filter (seperti di screenshot) --}}
            <aside class="hidden md:block w-full md:w-72 lg:w-80 flex-shrink-0">
                <form id="filter-form" method="GET" action="{{ route('products.index') }}">
                    <div class="bg-white rounded-3xl p-5 shadow-sm sticky top-24">
                        <h2 class="font-Grifter font-bold text-lg mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter &amp; Urutkan
                        </h2>

                        {{-- Search --}}
                        <div class="mb-5">
                            <label class="font-semibold text-sm block mb-2">Cari Produk</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Ketik nama produk..."
                                class="w-full px-3 py-2 border border-patungan-border rounded-full text-sm focus:ring-2 focus:ring-patungan-orange focus:border-patungan-orange transition-all duration-300" />
                        </div>

                        {{-- Platform --}}
                        <div class="mb-5">
                            <label class="font-semibold text-sm block mb-2">Platform</label>
                            <div class="space-y-2 text-sm">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="platform"
                                        value="all"
                                        {{ request('platform', 'all') === 'all' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="group-hover:text-patungan-orange transition-colors">Semua Aplikasi</span>
                                </label>

                                @foreach($platforms as $platform)
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="platform"
                                        value="{{ strtolower($platform->name) }}"
                                        {{ request('platform') === strtolower($platform->name) ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="group-hover:text-patungan-orange transition-colors">{{ $platform->name }}</span>
                                </label>
                                @endforeach
                            </div>
                            <button
                                type="button"
                                id="show-more-platforms"
                                class="mt-2 text-xs text-patungan-orange font-semibold hover:underline">
                                Lihat Semua (32)
                            </button>
                        </div>

                        {{-- Best Seller --}}
                        <div class="mb-5 border-t border-gray-200 pt-4">
                            <label class="font-semibold text-sm block mb-2">Best Seller</label>
                            <label class="flex items-center gap-2 cursor-pointer group text-sm">
                                <input
                                    type="checkbox"
                                    name="best_seller"
                                    value="1"
                                    {{ request('best_seller') ? 'checked' : '' }}
                                    class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                <span class="group-hover:text-patungan-orange transition-colors">Tampilkan hanya produk Best Seller</span>
                            </label>
                        </div>

                        {{-- Status --}}
                        <div class="mb-5 border-t border-gray-200 pt-4">
                            <label class="font-semibold text-sm block mb-2">Status</label>
                            <div class="space-y-2 text-sm">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="all"
                                        {{ request('status', 'all') === 'all' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="group-hover:text-patungan-orange transition-colors">Semua</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="tersedia"
                                        {{ request('status') === 'tersedia' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="group-hover:text-patungan-orange transition-colors">Tersedia</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="habis"
                                        {{ request('status') === 'habis' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="group-hover:text-patungan-orange transition-colors">Habis</span>
                                </label>
                            </div>
                        </div>

                        {{-- Tipe Langganan --}}
                        <div class="border-t border-gray-200 pt-4">
                            <label class="font-semibold text-sm block mb-2 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                </svg>
                                Tipe Langganan
                            </label>

                            @php
                            $subscriptionType = request('subscription_type', 'all');
                            @endphp

                            <div class="space-y-2 text-sm max-h-[260px] overflow-y-auto pr-1">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="all"
                                        {{ $subscriptionType === 'all' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Semua</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="private"
                                        {{ $subscriptionType === 'private' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Private</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="sharing"
                                        {{ $subscriptionType === 'sharing' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Sharing</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="sharing_1p1u"
                                        {{ $subscriptionType === 'sharing_1p1u' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Sharing 1P1U</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="sharing_1p2u"
                                        {{ $subscriptionType === 'sharing_1p2u' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Sharing 1P2U</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="invite"
                                        {{ $subscriptionType === 'invite' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Invite</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="family_plan_head"
                                        {{ $subscriptionType === 'family_plan_head' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Family Plan Head</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="family_plan_invite"
                                        {{ $subscriptionType === 'family_plan_invite' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Family Plan Invite</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="head"
                                        {{ $subscriptionType === 'head' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Head</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="admin"
                                        {{ $subscriptionType === 'admin' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Admin</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="subscription_type" value="key_code"
                                        {{ $subscriptionType === 'key_code' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Key / Code</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </aside>

            {{-- MAIN CONTENT: Product Grid --}}
            <main class="flex-1 w-full">
                {{-- Mobile Filter Button --}}
                <button
                    id="mobile-filter-btn"
                    type="button"
                    class="md:hidden mb-4 flex items-center justify-center gap-2 w-full rounded-full h-12 px-6 bg-white border border-patungan-border hover:bg-gray-50 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span class="font-semibold text-base">Filter &amp; Urutkan</span>
                </button>

                {{-- Header with Total Count --}}
                <div class="flex items-center justify-between mb-6 md:mb-8">
                    <div class="flex items-center gap-3">
                        <h3 class="font-Grifter font-bold text-xl md:text-2xl">
                            @if(request('platform') && request('platform') !== 'all')
                            {{ ucfirst(request('platform')) }}
                            @else
                            Semua Aplikasi
                            @endif
                        </h3>
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-patungan-orange/10 text-patungan-green font-bold text-sm">
                            {{ $products->total() }} total
                        </span>
                    </div>
                </div>

                {{-- Product Grid --}}
                @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 md:gap-8">
                    @foreach($products as $product)
                    <x-product-card :product="$product" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($products->hasPages())
                <div class="mt-8 md:mt-12">
                    {{ $products->links() }}
                </div>
                @endif
                @else
                {{-- Empty State --}}
                <div class="text-center py-16 md:py-24">
                    <div class="flex justify-center mb-6">
                        <div class="relative w-24 h-24">
                            <div class="absolute inset-0 bg-gray-200 rounded-full animate-ping opacity-75"></div>
                            <div class="relative flex items-center justify-center w-full h-full bg-gray-200 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="w-10 h-10 text-gray-400">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <h3 class="font-bold text-xl md:text-2xl text-gray-400 mb-2">Produk tidak ditemukan</h3>
                    <p class="text-gray-400 mb-6">Coba gunakan filter lain atau reset filter untuk melihat semua produk.</p>
                    <a
                        href="{{ route('products.index') }}"
                        class="hover-playful inline-flex items-center justify-center rounded-full h-11 md:h-12 px-6 md:px-9 gap-2 bg-patungan-orange text-white font-bold text-base">
                        Lihat Semua Produk
                    </a>
                </div>
                @endif
            </main>
        </div>
    </div>
</section>

<x-footer />
@endsection

@push('after-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Desktop form
        const desktopForm = document.getElementById('filter-form');
        const desktopInputs = desktopForm ? desktopForm.querySelectorAll('input[type="radio"], input[type="checkbox"]') : [];

        // Mobile form and sidebar
        const sidebar = document.getElementById('filter-sidebar');
        const sidebarBackdrop = document.getElementById('filter-sidebar-backdrop');
        const sidebarPanel = document.getElementById('filter-sidebar-panel');
        const mobileFilterBtn = document.getElementById('mobile-filter-btn');
        const closeFilterBtn = document.getElementById('close-filter-btn');

        // Helpers ---------------------------------------------------------------
        const openSidebar = () => {
            if (!sidebar || !sidebarPanel) return;
            sidebar.dataset.state = 'open';
            sidebar.classList.remove('hidden');
            requestAnimationFrame(() => {
                sidebarBackdrop?.classList.remove('opacity-0', 'pointer-events-none');
                sidebarBackdrop?.classList.add('opacity-100');
                sidebarPanel.classList.remove('-translate-x-full');
                sidebarPanel.classList.add('translate-x-0');
            });
            document.body.style.overflow = 'hidden';
        };

        const closeSidebar = () => {
            if (!sidebar || !sidebarPanel) return;
            sidebar.dataset.state = 'closed';
            sidebarBackdrop?.classList.add('opacity-0', 'pointer-events-none');
            sidebarBackdrop?.classList.remove('opacity-100');
            sidebarPanel.classList.add('-translate-x-full');
            sidebarPanel.classList.remove('translate-x-0');
            setTimeout(() => {
                sidebar.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        };

        if (sidebar && !sidebar.dataset.state) {
            sidebar.dataset.state = 'closed';
        }

        // Desktop filters - auto submit on change (radio & checkbox)
        desktopInputs.forEach(input => {
            input.addEventListener('change', () => desktopForm.submit());
        });

        // Mobile sidebar controls
        if (mobileFilterBtn) {
            mobileFilterBtn.addEventListener('click', openSidebar);
        }

        if (closeFilterBtn) {
            closeFilterBtn.addEventListener('click', closeSidebar);
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', closeSidebar);
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && sidebar?.dataset.state === 'open') {
                closeSidebar();
            }
        });
    });
</script>
@endpush