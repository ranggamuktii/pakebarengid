@props(['product'])

@php
// --- LOGIKA PENCARIAN HARGA BARU ---
$priceToShow = null;
$unitToShow = 'bulan'; // Default unit
$cheapestVariant = null;
$variants = collect();

// Kumpulkan semua varian (details) dari semua paket produk
if ($product->relationLoaded('packages')) {
$variants = $product->packages->flatMap(function ($package) {
return $package->details;
});
}

if ($variants->isNotEmpty()) {
// 1. Filter semua varian yang satuannya 'Bulan' (case-insensitive)
$monthlyVariants = $variants->filter(function ($variant) {
return str_ireplace('s', '', strtolower($variant->duration_unit ?? '')) === 'bulan';
});

// 2. Cek apakah ada varian bulanan
if ($monthlyVariants->isNotEmpty()) {
// Jika ADA, cari yang termurah di antara varian bulanan
$cheapestVariant = $monthlyVariants->sortBy('price')->first();
} else {
// Jika TIDAK ADA varian bulanan, cari yang termurah dari SEMUA varian (harian, dll)
$cheapestVariant = $variants->sortBy('price')->first();
}

// Ambil harga dan unit dari varian termurah yang terpilih
if ($cheapestVariant) {
$priceToShow = $cheapestVariant->price;
$unitToShow = $cheapestVariant->duration_unit;
}
}

// 3. Fallback terakhir jika tidak ada varian sama sekali
if (is_null($priceToShow)) {
$priceToShow = $product->price_per_person;
}

// Ambil semua opsi durasi yang tersedia untuk ditampilkan di badge
$availableDurations = $variants->pluck('duration_value')->unique()->sort()->implode(', ');

// Eager load di controller: with(['packages.details'])
$variants = $product->packages?->flatMap->details ?? collect();

// Pilih varian populer (jika ada), else termurah bulanan, else termurah global
$popularDetail = $variants->firstWhere('is_popular', true);
$monthly = $variants->filter(fn($v) => in_array(strtolower($v->duration_unit), ['bulan','month']));
$cheapest = ($monthly->isNotEmpty() ? $monthly : $variants)->sortBy('price')->first();

$showDetail = $popularDetail ?: $cheapest;
$priceToShow = (int) ($showDetail->price ?? 0);
$unitToShow = strtolower($showDetail->duration_unit ?? 'bulan');

// Tampilkan "/orang" hanya jika paketnya Sharing/Patungan (bukan private)
$perPerson = false;
if ($showDetail && $showDetail->relationLoaded('package')) {
$pkg = $showDetail->package;
// patungan jika seats > 1 atau nama paket khusus patungan
$perPerson = ((int)($pkg->seats ?? 1) > 1) || str_contains(strtolower($pkg->name ?? ''), 'sharing');
}
@endphp

<div class="relative pt-4 h-full">

    <a href="{{ route('front.details', $product->slug) }}" class="group relative flex flex-col justify-between h-full rounded-2xl overflow-hidden bg-white shadow-sm border border-gray-200 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">

        {{-- Badge produk populer (berdasarkan kolom products.is_popular) --}}
        @if($product->is_popular)
        <span class="absolute top-2 right-2 z-10 px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-600 ring-1 ring-red-200">
            🔥 Paling Populer
        </span>
        @endif

        {{-- Bagian Konten Utama --}}
        <div class="p-5 flex flex-col">

            {{-- Header: Ikon & Nama --}}
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 flex-shrink-0 rounded-lg overflow-hidden flex items-center justify-center p-1 bg-gray-100">
                    <img loading="lazy" src="{{ Storage::url($product->photo) }}" class="w-full h-full object-contain" alt="{{ $product->name }} icon">
                </div>
                <p class="font-bold text-lg text-gray-800">{{ $product->name }}</p>
            </div>

            <hr class="border-gray-200/80 my-1">

            {{-- Detail Harga --}}
            <div class="mt-4">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">Mulai dari</p>
                    @if($availableDurations)
                    <div class="flex items-center rounded-full py-1 px-3 gap-1 bg-teal-50 text-teal-700">
                        {{-- Menampilkan semua durasi yang ada untuk info tambahan --}}
                        <p class="font-bold text-xs">{{ $availableDurations }} Bulan</p>
                    </div>
                    @endif
                </div>
                <div class="mt-1">
                    <p class="font-extrabold text-2xl text-gray-800">
                        Rp {{ number_format($priceToShow, 0, ',', '.') }}
                        {{-- PERUBAHAN: Satuan harga sekarang dinamis --}}
                        <span class="font-medium text-base text-gray-500">/{{ strtolower($unitToShow) }}</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi (CTA) --}}
        <div class="mt-auto p-4 bg-gray-50/50">
            <div class="w-full flex items-center justify-center rounded-lg h-12 px-6 bg-patungan-green text-white font-bold group-hover:bg-patungan-green/90 transition-colors">
                <span>Pesan</span>
            </div>
        </div>
    </a>
</div>