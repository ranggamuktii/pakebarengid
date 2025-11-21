@props(['product'])

@php
    $variants = $product->packages?->flatMap->details ?? collect();
    $popularDetail = $variants->firstWhere('is_popular', true);
    $monthly = $variants->filter(fn($v) => in_array(strtolower($v->duration_unit), ['bulan', 'month']));
    $cheapest = ($monthly->isNotEmpty() ? $monthly : $variants)->sortBy('price')->first();
    $showDetail = $popularDetail ?: $cheapest;

    $priceToShow = (int) ($showDetail->price ?? ($product->price_per_person ?? 0));
    $unitToShow = strtolower($showDetail->duration_unit ?? 'bulan');
    $durationValue = $showDetail->duration_value ?? 1;
@endphp

<div class="h-full w-full">
    <a href="{{ route('front.details', $product->slug) }}"
        class="group flex flex-col h-full bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200 hover:shadow-lg hover:border-emerald-500 hover:-translate-y-0.5">

        {{-- BANNER (h-32) --}}
        <div class="relative h-32 w-full overflow-hidden bg-gray-100">
            <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">

            <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/40 to-transparent opacity-60"></div>

            {{-- BADGE: Menggunakan kata "Mulai" agar user tahu ada opsi lain --}}
            <div class="absolute top-2 right-2">
                <span
                    class="inline-flex items-center gap-1 rounded-md bg-white/95 backdrop-blur-sm px-2 py-1 text-[10px] font-bold text-emerald-700 shadow-sm">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Mulai {{ $durationValue }} {{ ucfirst($unitToShow) }}
                </span>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="p-3 flex flex-col flex-1 gap-2">

            <div class="flex items-center gap-2.5">
                <div
                    class="h-9 w-9 shrink-0 rounded-lg bg-gray-50 border border-gray-100 p-1 flex items-center justify-center">
                    <img src="{{ Storage::url($product->photo) }}" class="h-full w-full object-contain" alt="icon">
                </div>
                <div class="min-w-0 flex-1">
                    <h3
                        class="font-bold text-gray-900 truncate text-sm leading-tight group-hover:text-emerald-600 transition-colors">
                        {{ $product->name }}
                    </h3>
                    <p class="text-[10px] text-gray-500 truncate mt-0.5">
                        {{ $product->tagline ?? ($product->keypoints->first()->name ?? 'Layanan Premium') }}
                    </p>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-200 my-0.5"></div>

            <div class="flex justify-between items-end">
                {{-- Mini Features --}}
                <div class="flex flex-col gap-0.5">
                    <div class="flex items-center gap-1 text-[10px] text-gray-500 font-medium">
                        <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Garansi Aktif</span>
                    </div>
                    <div class="flex items-center gap-1 text-[10px] text-gray-500 font-medium">
                        <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>Proses Cepat</span>
                    </div>
                </div>

                {{-- Price --}}
                <div class="text-right">
                    <span class="text-[9px] text-gray-400 block leading-none mb-0.5">Mulai dari</span>
                    <span class="text-base font-extrabold text-emerald-600 leading-none">
                        Rp {{ number_format($priceToShow, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="flex-1"></div>

            <div class="mt-1">
                <div
                    class="w-full flex items-center justify-center gap-1.5 rounded-lg bg-emerald-600 py-2 text-center text-xs font-bold text-white shadow-sm transition-all hover:bg-emerald-700 hover:shadow-md active:scale-[0.98]">
                    Lihat Produk
                    <svg class="w-3 h-3 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </div>
            </div>

        </div>
    </a>
</div>
