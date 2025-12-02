@extends('layouts.master')

@section('content')
<x-navbar :promoCoupon="$promoCoupon" />

{{-- Hero Section --}}
<header class="flex flex-col items-center w-full max-w-[1280px] mx-auto px-6 pb-8 pt-16 sm:pt-20 md:px-16 md:pb-12 md:pt-[25px]">
    <h1 class="font-Grifter text-2xl sm:text-3xl md:text-6xl text-center mt-4 md:mt-[42px] leading-tight md:leading-[60px]">
        Semua Layanan Premium
    </h1>
    <p class="text-md md:text-lg text-center mt-2 md:max-w-[70%] text-patungan-grey font-medium">
        Temukan berbagai layanan premium dengan harga lebih hemat. Filter sesuai kebutuhanmu!
    </p>

    {{-- SEO Hidden Content for Better Indexing --}}
    <div class="sr-only" aria-hidden="true">
        <h2>Katalog Lengkap Akun Sharing dan Patungan Premium Murah</h2>
        <p>Daftar produk akun sharing: Netflix murah, Spotify Premium murah, YouTube Premium murah, Disney+ Hotstar murah, Viu Premium, Canva Pro, Grammarly Premium, Apple Music, Amazon Prime Video, HBO GO, WeTV, iQIYI, dan layanan premium lainnya dengan sistem patungan aman.</p>
        <p>Keyword: akun sharing netflix, akun sharing spotify, patungan netflix murah, patungan spotify premium, beli akun premium murah, langganan netflix murah, langganan spotify murah, share akun premium, subscription sharing indonesia</p>
    </div>
</header>

{{-- Main Content: Sidebar + Product Grid --}}
<section class="w-full bg-gray-50/50 py-12 md:py-16">
    <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">
        <div class="grid grid-cols-1 md:grid-cols-[280px_1fr] lg:grid-cols-[320px_1fr] gap-6 md:gap-8">

            {{-- SIDEBAR: Filters (desktop = static, mobile = overlay) --}}
            <aside
                id="filter-sidebar"
                class="fixed inset-0 z-50 hidden md:static md:inset-auto md:z-auto md:block">

                {{-- Backdrop (mobile only) --}}
                <div
                    id="filter-sidebar-backdrop"
                    class="absolute inset-0 bg-black/50 opacity-0 pointer-events-none transition-opacity duration-300 md:hidden">
                </div>

                {{-- Sidebar Panel --}}
                <div
                    id="filter-sidebar-panel"
                    class="bg-white w-[85%] max-w-sm md:max-w-none md:w-full h-full md:h-auto overflow-y-auto md:overflow-visible md:rounded-3xl p-5 md:p-6 md:sticky md:top-6 shadow-lg md:shadow-sm relative -translate-x-full md:translate-x-0 transition-transform duration-300">

                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-Grifter font-bold text-xl md:text-2xl flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter & Urutkan
                        </h2>
                        <button
                            id="close-filter-btn"
                            type="button"
                            class="md:hidden p-2 hover:bg-gray-100 rounded-full transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form id="filter-form" method="GET" action="{{ route('products.index') }}" class="space-y-6">
                        {{-- Search --}}
                        <div class="space-y-3">
                            <label class="font-semibold text-base md:text-lg block">Cari Produk</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Ketik nama produk..."
                                class="w-full px-4 py-2.5 border border-patungan-border rounded-full focus:ring-2 focus:ring-patungan-orange focus:border-patungan-orange transition-all duration-300" />
                        </div>

                        {{-- Platform Filter --}}
                        <div class="space-y-3">
                            <label class="font-semibold text-base md:text-lg block">Platform</label>
                            <div class="space-y-2 max-h-[200px] overflow-y-auto pr-2">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="platform"
                                        value="all"
                                        {{ request('platform', 'all') === 'all' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Semua Aplikasi</span>
                                </label>

                                @foreach($platforms as $platform)
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="platform"
                                        value="{{ strtolower($platform->name) }}"
                                        {{ request('platform') === strtolower($platform->name) ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">{{ $platform->name }}</span>
                                </label>
                                @endforeach

                                <button
                                    type="button"
                                    class="text-xs text-patungan-orange font-semibold hover:underline">
                                    Lihat Semua (32)
                                </button>
                            </div>
                        </div>

                        {{-- Best Seller Toggle --}}
                        <div class="space-y-3 border-t border-patungan-border pt-4">
                            <label class="font-semibold text-base md:text-lg block">Best Seller</label>
                            <label class="flex items-center justify-between cursor-pointer">
                                <span class="text-sm md:text-base">Tampilkan Hanya Best Seller</span>
                                <div class="relative">
                                    <input
                                        type="checkbox"
                                        name="best_seller"
                                        value="1"
                                        {{ request('best_seller') ? 'checked' : '' }}
                                        class="sr-only peer" />
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-patungan-orange rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-patungan-orange"></div>
                                </div>
                            </label>
                        </div>

                        {{-- Status --}}
                        <div class="space-y-3 border-t border-patungan-border pt-4">
                            <label class="font-semibold text-base md:text-lg block">Status</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="all"
                                        {{ request('status', 'all') === 'all' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Semua</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="tersedia"
                                        {{ request('status') === 'tersedia' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Tersedia</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="habis"
                                        {{ request('status') === 'habis' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Habis</span>
                                </label>
                            </div>
                        </div>

                        {{-- Tipe Langganan --}}
                        @php
                        $subscriptionType = request('subscription_type', 'all');
                        @endphp
                        <div class="space-y-3 border-t border-patungan-border pt-4">
                            <label class="font-semibold text-base md:text-lg block flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                                </svg>
                                Tipe Langganan
                            </label>

                            <div class="space-y-2 max-h-[260px] overflow-y-auto pr-2 text-sm md:text-base">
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
                                    <input type="radio" name="subscription_type" value="sharing"
                                        {{ $subscriptionType === 'sharing' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300">
                                    <span class="group-hover:text-patungan-orange transition-colors">Sharing</span>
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
                        <div class="pt-4 border-t border-patungan-border">
                            <a
                                href="{{ route('products.index') }}"
                                class="w-full flex items-center justify-center rounded-full h-11 md:h-12 px-6 gap-2 bg-white border border-patungan-border text-patungan-grey font-semibold text-base hover:bg-gray-50 transition-all duration-300">
                                Reset Filter
                            </a>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- MAIN CONTENT: Product Grid --}}
            <main class="w-full">
                {{-- Mobile Filter Button --}}
                <button
                    id="mobile-filter-btn"
                    type="button"
                    class="md:hidden mb-4 flex items-center justify-center gap-2 w-full rounded-full h-12 px-6 bg-white border border-patungan-border hover:bg-gray-50 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span class="font-semibold text-base">Filter & Urutkan</span>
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
        const form = document.getElementById('filter-form');
        const sidebar = document.getElementById('filter-sidebar');
        const sidebarBackdrop = document.getElementById('filter-sidebar-backdrop');
        const sidebarPanel = document.getElementById('filter-sidebar-panel');
        const mobileFilterBtn = document.getElementById('mobile-filter-btn');
        const closeFilterBtn = document.getElementById('close-filter-btn');
        let searchTimeout;

        // Auto-submit on change (radio/checkbox)
        if (form) {
            const inputs = form.querySelectorAll('input[type="radio"], input[type="checkbox"]');
            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    form.submit();
                });
            });

            // Debounced search
            const searchInput = form.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        form.submit();
                    }, 500);
                });
            }
        }

        const openSidebar = () => {
            if (!sidebar || !sidebarPanel || !sidebarBackdrop) return;
            sidebar.classList.remove('hidden');
            requestAnimationFrame(() => {
                sidebarBackdrop.classList.remove('opacity-0', 'pointer-events-none');
                sidebarBackdrop.classList.add('opacity-100');
                sidebarPanel.classList.remove('-translate-x-full');
                sidebarPanel.classList.add('translate-x-0');
            });
            document.body.style.overflow = 'hidden';
        };

        const closeSidebar = () => {
            if (!sidebar || !sidebarPanel || !sidebarBackdrop) return;
            sidebarBackdrop.classList.add('opacity-0', 'pointer-events-none');
            sidebarBackdrop.classList.remove('opacity-100');
            sidebarPanel.classList.add('-translate-x-full');
            sidebarPanel.classList.remove('translate-x-0');
            setTimeout(() => {
                sidebar.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        };

        // Init state for mobile
        if (sidebar && window.innerWidth < 768) {
            sidebar.classList.add('hidden');
        }

        // Mobile filter button
        if (mobileFilterBtn) {
            mobileFilterBtn.addEventListener('click', openSidebar);
        }

        // Close button
        if (closeFilterBtn) {
            closeFilterBtn.addEventListener('click', closeSidebar);
        }

        // Backdrop click
        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', closeSidebar);
        }

        // ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && window.innerWidth < 768) {
                closeSidebar();
            }
        });
    });
</script>
@endpush