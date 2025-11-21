@props(['product'])

@php
    $variants = $product->packages?->flatMap->details ?? collect();
    $popularDetail = $variants->firstWhere('is_popular', true);
    $monthly = $variants->filter(fn($v) => in_array(strtolower($v->duration_unit), ['bulan', 'month']));
    $cheapest = ($monthly->isNotEmpty() ? $monthly : $variants)->sortBy('price')->first();
    $showDetail = $popularDetail ?: $cheapest;

    $priceToShow = (int) ($showDetail->price ?? ($product->price_per_person ?? 0));
    $unitToShow = strtolower($showDetail->duration_unit ?? 'bulan');

    $perPerson = false;
    if ($showDetail && $showDetail->relationLoaded('package')) {
        $pkg = $showDetail->package;
        $perPerson = (int) ($pkg->seats ?? 1) > 1 || str_contains(strtolower($pkg->name ?? ''), 'sharing');
    }

    $durations = $variants->pluck('duration_value')->filter()->unique()->sort()->values();
@endphp

<div class="h-full w-full">
    <a href="{{ route('front.details', $product->slug) }}"
        class="group relative flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-emerald-300 dark:bg-neutral-900 dark:border-neutral-800">

        {{-- 1. BANNER (h-36 / 144px) --}}
        <div class="relative h-36 w-full overflow-hidden bg-gray-100">
            <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">

            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>

            {{-- Badges --}}
            <div class="absolute top-2 right-2 flex flex-col items-end gap-1">
                @if ($product->is_popular)
                    <span
                        class="rounded bg-red-500/90 backdrop-blur-md px-1.5 py-0.5 text-[10px] font-bold text-white shadow-sm">
                        🔥 Populer
                    </span>
                @endif
                @if ($perPerson)
                    <span
                        class="rounded bg-emerald-500/90 backdrop-blur-md px-1.5 py-0.5 text-[10px] font-bold text-white shadow-sm">
                        👥 Sharing
                    </span>
                @endif
            </div>
        </div>

        {{-- 2. FLOATING ICON --}}
        <div
            class="absolute top-[124px] left-3 h-10 w-10 overflow-hidden rounded-lg border-2 border-white bg-white shadow-md dark:border-neutral-900 dark:bg-neutral-800 z-10">
            <img src="{{ Storage::url($product->photo) }}" class="h-full w-full object-contain p-1" alt="icon">
        </div>

        {{-- 3. COMPACT CONTENT BODY --}}
        <div class="flex flex-1 flex-col px-3 pt-9 pb-3">

            {{-- HEADER ROW: Name (Left) & Price (Right) --}}
            <div class="flex items-start justify-between gap-2">
                {{-- Left: Title --}}
                <h3
                    class="min-w-0 flex-1 text-sm font-bold text-gray-900 leading-tight dark:text-white group-hover:text-emerald-600 transition-colors line-clamp-2">
                    {{ $product->name }}
                </h3>

                {{-- Right: Price Block --}}
                <div class="flex flex-col items-end shrink-0 text-right">
                    <span class="text-[9px] text-gray-400 font-medium leading-none mb-0.5">Mulai dari</span>
                    <div class="flex items-baseline gap-0.5">
                        <span class="text-base font-extrabold text-emerald-600 dark:text-emerald-400 leading-none">
                            {{ number_format($priceToShow, 0, ',', '.') }}
                        </span>
                    </div>
                    <span class="text-[9px] text-gray-400 leading-none mt-0.5">/ {{ $unitToShow }}</span>
                </div>
            </div>

            {{-- Durations (Tepat di bawah judul) --}}
            @if ($durations->isNotEmpty())
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach ($durations->take(3) as $d)
                        <span
                            class="inline-block rounded bg-gray-100 px-1.5 py-[2px] text-[9px] font-semibold text-gray-600 dark:bg-neutral-800 dark:text-neutral-400 border border-gray-200 dark:border-neutral-700">
                            {{ $d }} Bulan
                        </span>
                    @endforeach
                    @if ($durations->count() > 3)
                        <span class="text-[9px] text-gray-400 font-medium px-1">+{{ $durations->count() - 3 }}</span>
                    @endif
                </div>
            @else
                {{-- Spacer jika tidak ada durasi agar card tidak terlalu pendek aneh --}}
                <div class="h-4"></div>
            @endif

        </div>
    </a>
</div>
