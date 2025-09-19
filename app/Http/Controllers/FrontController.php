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


    public function apiIndex(Request $request)
    {
        $query = \App\Models\Product::with(['packages.details']);

        // Jika ada input pencarian, tambahkan kondisi WHERE
        if ($request->has('search') && $request->input('search') != '') {
            $searchTerm = $request->input('search');
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        // Lakukan paginasi setelah semua kondisi diterapkan
        $products = $query->latest()->paginate(6);

        // Penting: appends() agar paginasi "ingat" query pencarian
        $products->appends($request->query());

        // Render komponen card menjadi HTML
        $html = view('front.partials._product_list', ['products' => $products])->render();

        // Kirim HTML beserta info halaman terakhir dan jumlah total
        return response()->json([
            'html' => $html,
            'last_page' => $products->lastPage(),
            'total' => $products->total(),
        ]);
    }

    public function details(Product $product)
    {
        $product->load(['keypoints', 'packages.details']);

        $packages = $product->packages()
            ->where('is_enabled', true)
            ->with(['details' => fn($q) => $q->where('is_active', true)->orderBy('price')])
            ->orderBy('id')
            ->get();

        // $defaultPackage = $packages->firstWhere('is_default', true) ?? $packages->first();

        $ppn = 0.11;
        $price = $product->price_per_person;

        $totalPpn = $price * $ppn;

        // if ($defaultPackage) {
        //     $price = $defaultPackage->type === 'patungan'
        //         ? (int) ($defaultPackage->price_per_seat ?? 0)
        //         : (int) ($defaultPackage->price_total ?? 0);
        // } else {
        //     $price = (int) ($product->price_per_person ?? 0);
        // }

        $grandTotal = $totalPpn + $price;
        // $grandTotal = $price;

        return view('front.details', compact('product', 'packages', 'grandTotal', 'totalPpn'));
    }
}
