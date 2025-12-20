@extends('layouts.master')

@section('content')
<x-navbar :promoCoupon="$promoCoupon" />

{{-- Hero Section --}}
<header class="flex flex-col items-center w-full max-w-[1280px] mx-auto px-6 pb-8 pt-16 sm:pt-20 md:px-16 md:pb-12 md:pt-[25px]">
    <h1 class="font-Grifter text-2xl sm:text-3xl md:text-6xl text-center mt-4 md:mt-[42px] leading-tight md:leading-[60px]">
        Semua Peralatan &amp; Paket Sewa
    </h1>
    <p class="text-md md:text-lg text-center mt-2 md:max-w-[70%] text-patungan-grey font-medium">
        Temukan berbagai peralatan audio &amp; video seperti kamera, lensa, microphone, lighting, gimbal, dan gear produksi
        lainnya. Pilih paket dan durasi sewa sesuai kebutuhanmu.
    </p>

    {{-- SEO Hidden Content for Better Indexing --}}
    <div class="sr-only" aria-hidden="true">
        <h2>Katalog Lengkap Rental Peralatan Audio &amp; Video</h2>
        <p>Daftar peralatan yang dapat disewa di Pakebareng mencakup kamera mirrorless dan DSLR, berbagai jenis lensa, microphone untuk recording dan podcast, lighting studio, gimbal, serta aksesoris pendukung produksi konten.</p>
        <p>Keyword: rental kamera, sewa kamera murah, rental lensa, sewa alat audio video, sewa lighting, rental gimbal, sewa gear produksi, rental peralatan konten, sewa kamera harian, sewa kamera bulanan</p>
    </div>
</header>

{{-- Main Content: Filter + Product Grid --}}
<section class="w-full bg-gray-50/50 py-12 md:py-16">
    <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">
        <div class="grid grid-cols-1 md:grid-cols-[280px_1fr] lg:grid-cols-[320px_1fr] gap-6 md:gap-8">

            {{-- DESKTOP: Sidebar Filter dengan Pills --}}
            <aside class="hidden md:block">
                <div class="bg-white rounded-3xl p-6 shadow-sm sticky top-6">
                    <div class="flex items-center gap-2 mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <h2 class="font-Grifter font-bold text-lg">Filter & Urutkan</h2>
                    </div>

                    <form id="filter-form-desktop" method="GET" action="{{ route('products.index') }}" class="space-y-5">
                        {{-- Platform Pills --}}
                        <div>
                            <label class="font-semibold text-sm block mb-3">Platform</label>
                            <div class="flex flex-wrap gap-2 max-h-[300px] overflow-y-auto pr-1">
                                <label class="cursor-pointer">
                                    <input type="radio" name="platform" value="all" {{ request('platform', 'all') === 'all' ? 'checked' : '' }} class="sr-only peer" />
                                    <span class="inline-block px-3 py-1.5 rounded-full border border-gray-300 text-xs font-medium transition-all peer-checked:bg-patungan-orange peer-checked:text-white peer-checked:border-patungan-orange hover:border-patungan-orange">Semua</span>
                                </label>
                                @foreach($platforms as $platform)
                                <label class="cursor-pointer">
                                    <input type="radio" name="platform" value="{{ strtolower($platform->name) }}" {{ request('platform') === strtolower($platform->name) ? 'checked' : '' }} class="sr-only peer" />
                                    <span class="inline-block px-3 py-1.5 rounded-full border border-gray-300 text-xs font-medium transition-all peer-checked:bg-patungan-orange peer-checked:text-white peer-checked:border-patungan-orange hover:border-patungan-orange">{{ $platform->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Best Seller --}}
                        <div class="pt-4 border-t border-gray-200 space-y-3">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="best_seller" value="1" {{ request('best_seller') ? 'checked' : '' }} class="sr-only peer" />
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-patungan-orange rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-patungan-orange"></div>
                                <span class="font-semibold text-sm">Best Seller</span>
                            </label>
                            <a href="{{ route('products.index') }}" class="inline-block text-sm text-patungan-grey hover:text-patungan-orange font-medium">Reset Filter</a>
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

        {{-- MOBILE: Sidebar Filter --}}
        <aside id="filter-sidebar" class="md:hidden fixed inset-0 z-50 hidden">
            <div id="filter-backdrop" class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300"></div>
            <div id="filter-panel" class="bg-white w-[85%] max-w-sm h-full overflow-y-auto p-5 shadow-lg relative -translate-x-full transition-transform duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-Grifter font-bold text-xl">Filter & Urutkan</h2>
                    <button id="close-filter-btn" type="button" class="p-2 hover:bg-gray-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="filter-form-mobile" method="GET" action="{{ route('products.index') }}" class="space-y-6">
                    <div class="space-y-3">
                        <label class="font-semibold text-base block">Platform</label>
                        <div class="space-y-2 max-h-[200px] overflow-y-auto pr-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="platform" value="all" {{ request('platform', 'all') === 'all' ? 'checked' : '' }} class="w-4 h-4 text-patungan-orange" />
                                <span class="text-sm">Semua Aplikasi</span>
                            </label>
                            @foreach($platforms as $platform)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="platform" value="{{ strtolower($platform->name) }}" {{ request('platform') === strtolower($platform->name) ? 'checked' : '' }} class="w-4 h-4 text-patungan-orange" />
                                <span class="text-sm">{{ $platform->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="font-semibold text-base block">Best Seller</label>
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="text-sm">Tampilkan Hanya Best Seller</span>
                            <input type="checkbox" name="best_seller" value="1" {{ request('best_seller') ? 'checked' : '' }} class="sr-only peer" />
                            <div class="relative w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-patungan-orange"></div>
                        </label>
                    </div>

                    <div class="pt-4 border-t space-y-3">
                        <button type="submit" class="w-full rounded-full h-12 px-6 bg-patungan-orange text-white font-semibold">Terapkan Filter</button>
                        <a href="{{ route('products.index') }}" class="w-full flex items-center justify-center rounded-full h-12 px-6 bg-white border border-patungan-border text-patungan-grey font-semibold">Reset Filter</a>
                    </div>
                </form>
            </div>
        </aside>
    </div>
</section>

<x-footer />
@endsection @push('after-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const desktopForm = document.getElementById('filter-form-desktop');
        const mobileForm = document.getElementById('filter-form-mobile');
        const sidebar = document.getElementById('filter-sidebar');
        const mobileFilterBtn = document.getElementById('mobile-filter-btn');
        const closeFilterBtn = document.getElementById('close-filter-btn');

        // Desktop: Auto-submit on filter change
        if (desktopForm) {
            const inputs = desktopForm.querySelectorAll('input[type="radio"], input[type="checkbox"]');
            inputs.forEach(input => {
                input.addEventListener('change', () => desktopForm.submit());
            });
        }

        // Mobile sidebar toggle
        if (mobileFilterBtn && sidebar) {
            mobileFilterBtn.addEventListener('click', function() {
                const backdrop = document.getElementById('filter-backdrop');
                const panel = document.getElementById('filter-panel');

                sidebar.classList.remove('hidden');
                setTimeout(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    panel.classList.remove('-translate-x-full');
                    panel.classList.add('translate-x-0');
                }, 10);
                document.body.style.overflow = 'hidden';
            });
        }

        if (closeFilterBtn && sidebar) {
            closeFilterBtn.addEventListener('click', function() {
                const backdrop = document.getElementById('filter-backdrop');
                const panel = document.getElementById('filter-panel');

                backdrop.classList.add('opacity-0');
                backdrop.classList.remove('opacity-100');
                panel.classList.add('-translate-x-full');
                panel.classList.remove('translate-x-0');
                setTimeout(() => {
                    sidebar.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 300);
            });
        }

        // Close sidebar when clicking backdrop
        const backdrop = document.getElementById('filter-backdrop');
        if (backdrop) {
            backdrop.addEventListener('click', function() {
                const panel = document.getElementById('filter-panel');
                backdrop.classList.add('opacity-0');
                backdrop.classList.remove('opacity-100');
                panel.classList.add('-translate-x-full');
                panel.classList.remove('translate-x-0');
                setTimeout(() => {
                    sidebar.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 300);
            });
        }
    });
</script>
@endpush