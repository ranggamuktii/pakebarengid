@props(['product'])

@php
$details = $product->packages?->flatMap(function($pkg) {
return $pkg->details?->where('is_active', true) ?? collect();
}) ?? collect();
$cheapest = $details->sortBy('price')->first();
$showDetail = $cheapest;

$priceToShow = (int) ($showDetail->price ?? ($product->price_per_person ?? 0));
$unitToShow = $showDetail->duration_unit ?? 'bulan';
$durationValue = $showDetail->duration_value ?? 1;
@endphp

<div class="h-full w-full">
    <a
        @if(config('app.store_mode')==='maintenance' )
        href="#"
        onclick="event.preventDefault(); window.dispatchEvent(new CustomEvent('show-maintenance-modal'))"
        @else
        href="{{ route('front.details', $product->slug) }}"
        @endif
        class="group flex flex-col h-full bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200 hover:shadow-lg hover:border-emerald-500 hover:-translate-y-0.5">

        {{-- BANNER (h-32) --}}
        <div class="relative h-32 w-full overflow-hidden bg-gray-100">
            <img src="{{ $product->thumbnail ? asset('storage/' . ltrim($product->thumbnail, '/')) : asset('assets/images/thumbnails/select-product.png') }}" alt="{{ $product->name }}"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">

            <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/40 to-transparent opacity-60"></div>

            {{-- BADGE: Menggunakan kata "Mulai" agar user tahu ada opsi lain --}}
            <div class="absolute top-2 right-2">
                <span
                    class="inline-flex items-center gap-1 rounded-xl bg-white/95 backdrop-blur-sm px-2.5 py-1.5 text-sm font-bold text-emerald-700 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Mulai {{ $durationValue }} {{ \App\Support\LocaleHelper::durationUnit($unitToShow) }}
                </span>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="p-4 flex flex-col flex-1 gap-2.5">

            <div class="flex items-center gap-2">
                <div
                    class="h-10 w-10 shrink-0 rounded-xl bg-gray-50 border border-gray-100 p-1 flex items-center justify-center">
                    <img src="{{ $product->photo ? asset('storage/' . ltrim($product->photo, '/')) : asset('assets/images/icons/Star.svg') }}" class="h-full w-full object-contain" alt="icon">
                </div>
                <div class="min-w-0 flex-1">
                    <h3
                        class="font-bold text-gray-900 truncate text-lg leading-tight group-hover:text-emerald-600 transition-colors">
                        {{ $product->name }}
                    </h3>
                    <p class="text-sm text-gray-500 truncate mt-0.5">
                        {{ $product->tagline ?? ($product->keypoints->first()->name ?? 'Peralatan Unggulan') }}
                    </p>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-200 my-0.5"></div>

            <div class="flex justify-between items-end">
                {{-- Mini Features --}}
                <div class="flex flex-col gap-0.5">
                    <div class="flex items-center gap-1 text-sm text-gray-500 font-medium">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Garansi Aktif</span>
                    </div>
                    <div class="flex items-center gap-1 text-sm text-gray-500 font-medium">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>Proses Cepat</span>
                    </div>
                </div>

                {{-- Price --}}
                <div class="text-right">
                    <span class="text-sm text-gray-400 block leading-none mb-0.5">Mulai dari</span>
                    <span class="text-xl font-extrabold text-emerald-600 leading-none">
                        @if(config('app.store_mode') === 'maintenance')
                        Rp ??
                        @else
                        Rp {{ number_format($priceToShow, 0, ',', '.') }}
                        @endif
                    </span>
                </div>
            </div>

            <div class="flex-1"></div>

            <div class="mt-1">
                <div
                    class="w-full flex items-center justify-center gap-1.5 rounded-2xl bg-emerald-600 py-2.5 text-center text-base font-bold text-white shadow-sm transition-all hover:bg-emerald-700 hover:shadow-md active:scale-[0.98]">
                    Lihat Produk
                    <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </div>
            </div>

        </div>
    </a>
    @if(config('app.store_mode') === 'maintenance')
    <script>
        window.addEventListener('show-maintenance-modal', function() {
            if (document.getElementById('maintenance-modal')) return;
            const modal = document.createElement('div');
            modal.id = 'maintenance-modal';
            modal.innerHTML = `
                    <div style="position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);display:flex;align-items:center;justify-content:center;">
                        <div style="background:white;padding:2rem 2.5rem;border-radius:1.5rem;box-shadow:0 8px 32px rgba(0,0,0,0.18);max-width:90vw;text-align:center;">
                            <h2 style="font-size:1.5rem;font-weight:700;color:#059669;margin-bottom:0.5rem;">Maintenance</h2>
                            <div style="font-size:1.1rem;color:#444;margin-bottom:1.5rem;">Fitur detail produk sedang tidak tersedia karena maintenance.</div>
                            <button onclick="document.getElementById('maintenance-modal').remove()" style="background:#059669;color:white;font-weight:600;padding:0.5rem 1.5rem;border-radius:0.75rem;font-size:1rem;">Tutup</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        });
    </script>
    @endif
</div>