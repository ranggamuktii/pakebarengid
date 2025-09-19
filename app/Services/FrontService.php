<?php

namespace App\Services;

use App\Models\Product;

class FrontService
{
    public function getFrontPageData()
    {
        $popularProducts = Product::where('is_popular', 1)->latest()->get();

        // UBAH BARIS INI:
        $newProducts = Product::with(['packages.details'])->latest()->paginate(6);

        return compact('popularProducts', 'newProducts');
    }
}
