@extends('layouts.master')

@section('content')
<x-navbar :promoCoupon="$promoCoupon" />

{{-- Hero Section --}}
<header class="flex flex-col items-center w-full max-w-[1280px] mx-auto px-6 pb-8 pt-16 sm:pt-20 md:px-16 md:pb-12 md:pt-[25px]">
    <h1 class="font-Grifter text-2xl sm:text-3xl md:text-5xl text-center mt-4 md:mt-[42px] leading-tight md:leading-[60px]">
        Semua Layanan Premium
    </h1>
    <p class="text-md md:text-lg text-center mt-2 md:max-w-[70%] text-patungan-grey font-medium">
        Temukan berbagai layanan premium dengan harga lebih hemat. Filter sesuai kebutuhanmu!
    </p>
</header>

{{-- Main Content: Sidebar + Product Grid --}}
<section class="w-full bg-gray-50/50 py-12 md:py-16">
    <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">
        <div class="grid grid-cols-1 md:grid-cols-[280px_1fr] lg:grid-cols-[320px_1fr] gap-6 md:gap-8">

            {{-- SIDEBAR: Filters --}}
            <aside id="filter-sidebar" class="w-full md:w-auto fixed md:static inset-0 md:inset-auto z-50 md:z-auto bg-black/50 md:bg-transparent -translate-x-full md:translate-x-0 transition-transform duration-300">
                <div class="bg-white w-[85%] max-w-sm md:max-w-none md:w-full h-full md:h-auto overflow-y-auto md:overflow-visible rounded-3xl p-5 md:p-6 md:sticky md:top-6 shadow-lg md:shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-Grifter font-bold text-xl md:text-2xl">Filter & Urutkan</h2>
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
                            </div>
                        </div>

                        {{-- Best Seller Toggle --}}
                        <div class="space-y-3">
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

                        {{-- Status Filter --}}
                        <div class="space-y-3">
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
                                        value="available"
                                        {{ request('status') === 'available' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Tersedia</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="status"
                                        value="unavailable"
                                        {{ request('status') === 'unavailable' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Habis</span>
                                </label>
                            </div>
                        </div>

                        {{-- Subscription Type Filter --}}
                        <div class="space-y-3">
                            <label class="font-semibold text-base md:text-lg block">Tipe Langganan</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="type"
                                        value="all"
                                        {{ request('type', 'all') === 'all' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Semua</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="type"
                                        value="private"
                                        {{ request('type') === 'private' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Private</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="type"
                                        value="sharing"
                                        {{ request('type') === 'sharing' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Sharing</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="type"
                                        value="invite"
                                        {{ request('type') === 'invite' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Invite</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input
                                        type="radio"
                                        name="type"
                                        value="family"
                                        {{ request('type') === 'family' ? 'checked' : '' }}
                                        class="w-4 h-4 text-patungan-orange focus:ring-2 focus:ring-patungan-orange border-gray-300" />
                                    <span class="text-sm md:text-base group-hover:text-patungan-orange transition-colors">Family Plan</span>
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
        const inputs = form.querySelectorAll('input[type="radio"], input[type="checkbox"]');
        const sidebar = document.getElementById('filter-sidebar');
        const mobileFilterBtn = document.getElementById('mobile-filter-btn');
        const closeFilterBtn = document.getElementById('close-filter-btn');

        // Auto-submit on filter change
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                form.submit();
            });
        });

        // Mobile sidebar toggle
        if (mobileFilterBtn) {
            mobileFilterBtn.addEventListener('click', function() {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                document.body.style.overflow = 'hidden';
            });
        }

        if (closeFilterBtn) {
            closeFilterBtn.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                document.body.style.overflow = '';
            });
        }

        // Close sidebar when clicking overlay (only on mobile)
        if (sidebar) {
            sidebar.addEventListener('click', function(e) {
                if (e.target === sidebar && window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                    document.body.style.overflow = '';
                }
            });
        }
    });
</script>
@endpush