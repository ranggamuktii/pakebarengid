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
        $ppn = 0.11;
        $price = $product->price_per_person;
        $totalPpn = $price * $ppn;
        $grandTotal = $totalPpn + $price;
        return view('front.details', compact('product', 'grandTotal', 'totalPpn'));
    }
}
