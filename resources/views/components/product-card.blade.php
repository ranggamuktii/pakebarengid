@props(['product'])

@php
$variants = $product->packages?->flatMap->details ?? collect();

$popularDetail = $variants->firstWhere('is_popular', true);
$monthly = $variants->filter(fn($v) => in_array(strtolower($v->duration_unit), ['bulan','month']));
$cheapest = ($monthly->isNotEmpty() ? $monthly : $variants)->sortBy('price')->first();
$showDetail = $popularDetail ?: $cheapest;

$priceToShow = (int) ($showDetail->price ?? $product->price_per_person ?? 0);
$unitToShow  = strtolower($showDetail->duration_unit ?? 'bulan');

$perPerson = false;
if ($showDetail && $showDetail->relationLoaded('package')) {
    $pkg = $showDetail->package;
    $perPerson = ((int)($pkg->seats ?? 1) > 1) || str_contains(strtolower($pkg->name ?? ''), 'sharing');
}

$durations = $variants->pluck('duration_value')->filter()->unique()->sort()->values();
@endphp

<div class="relative h-full">
  <a href="{{ route('front.details', $product->slug) }}"
     class="group block h-full rounded-2xl p-[1px]
            bg-[linear-gradient(135deg,#10b981_0%,#06b6d4_50%,rgba(16,185,129,0.2)_100%)]
            transition-all duration-300 hover:-translate-y-0.5 focus:outline-none">
    <div class="h-full rounded-[15px] bg-white dark:bg-neutral-900
                shadow-[0_6px_24px_rgba(16,185,129,0.08)]">

      {{-- Header: icon + title + badges --}}
      <div class="p-5">
        <div class="flex items-center gap-4">
          <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-xl
                      bg-gray-50 dark:bg-neutral-800 ring-1 ring-gray-200/70 dark:ring-neutral-700">
            <img loading="lazy" src="{{ Storage::url($product->photo) }}" class="h-full w-full object-contain" alt="{{ $product->name }} icon">
          </div>
          <div class="min-w-0 flex-1">
            <p class="line-clamp-1 font-semibold text-gray-900 dark:text-white">{{ $product->name }}</p>
            <div class="mt-1 flex items-center gap-2">
              @if($product->is_popular)
                <span class="inline-flex items-center rounded-full bg-red-50 text-red-600 border border-red-200 px-2 py-0.5 text-[11px] font-semibold dark:bg-red-900/15 dark:border-red-900/40 dark:text-red-300">Populer</span>
              @endif
              @if($perPerson)
                <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 text-[11px] font-semibold dark:bg-emerald-900/15 dark:border-emerald-900/40 dark:text-emerald-300">/orang</span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="h-px w-full bg-gradient-to-r from-transparent via-gray-200 to-transparent dark:via-neutral-800"></div>

      {{-- Price + durations (no CTA) --}}
      <div class="px-5 py-4">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium text-gray-500 dark:text-neutral-400">Mulai dari</p>
          @if($durations->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 justify-end max-w-[60%]">
              @foreach($durations->take(3) as $d)
                <span class="rounded-full border border-teal-200 bg-teal-50 px-2 py-0.5 text-[11px] font-semibold text-teal-700 dark:bg-teal-900/15 dark:border-teal-900/40 dark:text-teal-300">{{ $d }} bln</span>
              @endforeach
              @if($durations->count() > 3)
                <span class="rounded-full border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-semibold text-gray-600 dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-300">+{{ $durations->count() - 3 }}</span>
              @endif
            </div>
          @endif
        </div>

        <div class="mt-2 flex items-end gap-2">
          <span class="text-[26px] leading-none font-extrabold tracking-tight text-gray-900 dark:text-white">
            Rp {{ number_format($priceToShow, 0, ',', '.') }}
          </span>
          <span class="pb-1 text-sm font-medium text-gray-500 dark:text-neutral-400">/ {{ $unitToShow }}</span>
        </div>
      </div>
    </div>
  </a>
</div>
