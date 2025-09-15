<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\FrontService;

class FrontController extends Controller
{
    protected $frontService;

    public function __construct(FrontService $frontService)
    {
        $this->frontService = $frontService;
    }

    public function index()
    {
        $data = $this->frontService->getFrontPageData();
        return view('front.index', $data);
    }

    public function details(Product $product)
    {
        $packages = $product->packages()
            ->when(!$product->enable_patungan, fn($q) => $q->where('type', '!=', 'patungan'))
            ->when(!$product->enable_private,  fn($q) => $q->where('type', '!=', 'private'))
            ->where('is_enabled', true)
            ->get();

        $defaultPackage = $packages->firstWhere('is_default', true) ?? $packages->first();

        $ppn = 0.11;
        $price = $product->price_per_person;

        $totalPpn = $price * $ppn;

        if ($defaultPackage) {
            $price = $defaultPackage->type === 'patungan'
                ? (int) ($defaultPackage->price_per_seat ?? 0)
                : (int) ($defaultPackage->price_total ?? 0);
        } else {
            // fallback lama (jika belum ada paket sama sekali)
            $price = (int) ($product->price_per_person ?? 0);
        }

        $grandTotal = $totalPpn + $price;
        // $grandTotal = $price;

        return view('front.details', compact('product', 'packages', 'defaultPackage', 'grandTotal', 'totalPpn'));
    }
}
