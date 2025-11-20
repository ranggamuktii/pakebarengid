<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\FrontService;
use App\Services\BookingService;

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

    public function details(Product $product, BookingService $bookingService)
    {
        // load relasi yang dibutuhkan oleh view
        $product->load(['keypoints', 'packages.details']);

        // paket aktif + detail aktif, berurutan
        $packages = $product->packages()
            ->where('is_enabled', true)
            ->with(['details' => fn($q) => $q->where('is_active', true)->orderBy('price')])
            ->orderBy('id')
            ->get();

        // harga dasar (tetap seperti sebelumnya)
        $price      = (int) $product->price_per_person;
        $grandTotal = $price;

        // 🔸 ambil seluruh grup, dikelompokkan per product_package_id (untuk Group Patungan tab)
        $groupsByPackage = $bookingService->getGroupsByProductForDetails($product->id);

        // kirim ke view
        return view('front.details', compact('product', 'packages', 'grandTotal', 'groupsByPackage'));
    }
}
