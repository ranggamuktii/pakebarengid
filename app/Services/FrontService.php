<?php

namespace App\Services;

use App\Models\Product;

class FrontService
{
    public function getFrontPageData()
    {
        // Produk populer + data paket aktif
        $popularProducts = Product::where('is_popular', 1)
            ->whereHas(
                'packages',
                fn($q) =>
                $q->where('is_enabled', true)
                    ->whereHas('details', fn($d) => $d->where('is_active', true))
            )
            ->with([
                'packages' => fn($q) => $q->where('is_enabled', true)
                    ->with(['details' => fn($d) => $d->where('is_active', true)]),
            ])
            ->latest()
            ->get();

        // Produk baru + data paket aktif (limit 9 untuk homepage)
        $newProducts = Product::whereHas(
            'packages',
            fn($q) =>
            $q->where('is_enabled', true)
                ->whereHas('details', fn($d) => $d->where('is_active', true))
        )
            ->with([
                'packages' => fn($q) => $q->where('is_enabled', true)
                    ->with(['details' => fn($d) => $d->where('is_active', true)]),
            ])
            ->latest()
            ->paginate(9);

        // Tambahkan info ringkas untuk kartu produk (min price & varian termurah)
        $popularProducts->each($this->attachMinDetail(...));
        $newProducts->getCollection()->each($this->attachMinDetail(...));

        return compact('popularProducts', 'newProducts');
    }

    /**
     * Menyuntikkan atribut bantu ke setiap Product:
     * - min_detail_price, min_detail_duration_value, min_detail_duration_unit, min_detail_package_seats
     */
    private function attachMinDetail(): \Closure
    {
        return function ($product) {
            $min = $product->packages
                ->flatMap->details
                ->sortBy('price')
                ->first();

            if ($min) {
                $product->min_detail_price           = (int) $min->price;
                $product->min_detail_duration_value  = (int) $min->duration_value;
                $product->min_detail_duration_unit   = $min->duration_unit;
                $product->min_detail_package_seats   = (int) ($min->package->seats ?? 1);
            }
        };
    }
}
