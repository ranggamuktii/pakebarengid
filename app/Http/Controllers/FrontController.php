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

        // Ambil coupon promo aktif (logic sama seperti di navbar.blade.php)
        $promoCoupon = \App\Models\Coupon::currentlyActive()
            ->where('is_featured', true)
            ->with('products:id,name')
            ->latest('updated_at')
            ->first();

        if (!$promoCoupon) {
            $promoCoupon = \App\Models\Coupon::currentlyActive()->with('products:id,name')->latest('updated_at')->first();
        }

        $data['promoCoupon'] = $promoCoupon;
        return view('front.index', $data);
    }


    public function apiIndex(Request $request)
    {
        $query = \App\Models\Product::with(['packages.details']);

        // Search with advanced keyword mapping and prioritization
        if ($request->has('search') && $request->input('search') != '') {
            $searchTerm = $request->input('search');
            $searchLower = strtolower(trim($searchTerm));

            // Get keyword mapping from config
            $keywordMap = config('search-keywords.keyword_map', []);

            $matchedProducts = [];
            $exactMatches = [];
            $partialMatches = [];

            // 1. Check for exact keyword matches (longest to shortest for better accuracy)
            $keywords = array_keys($keywordMap);
            usort($keywords, function ($a, $b) {
                return strlen($b) - strlen($a); // Sort by length descending
            });

            foreach ($keywords as $keyword) {
                if (strpos($searchLower, $keyword) !== false) {
                    $products = $keywordMap[$keyword];

                    // If keyword is exact match or very specific, prioritize
                    if ($searchLower === $keyword || strlen($keyword) > 10) {
                        $exactMatches = array_merge($exactMatches, $products);
                    } else {
                        $partialMatches = array_merge($partialMatches, $products);
                    }
                }
            }

            // Combine matches with exact matches first
            $matchedProducts = array_unique(array_merge($exactMatches, $partialMatches));

            if (!empty($matchedProducts)) {
                // Build query with smart prioritization
                $query->where(function ($q) use ($matchedProducts, $searchTerm, $exactMatches) {
                    // First priority: exact matches from config
                    if (!empty($exactMatches)) {
                        foreach (array_unique($exactMatches) as $product) {
                            $q->orWhere('name', 'like', '%' . $product . '%');
                        }
                    }

                    // Second priority: partial matches from config
                    foreach ($matchedProducts as $product) {
                        if (!in_array($product, $exactMatches)) {
                            $q->orWhere('name', 'like', '%' . $product . '%');
                        }
                    }

                    // Third priority: original search term (fallback)
                    $q->orWhere('name', 'like', '%' . $searchTerm . '%');
                });

                // Order by relevance: exact matches first
                if (!empty($exactMatches)) {
                    $query->orderByRaw("CASE 
                        WHEN LOWER(name) LIKE '%" . strtolower($exactMatches[0] ?? '') . "%' THEN 1
                        ELSE 2
                    END");
                }
            } else {
                // No keyword match - default search by name
                $query->where('name', 'like', '%' . $searchTerm . '%');
            }
        }        // Lakukan paginasi setelah semua kondisi diterapkan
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
        if (config('app.store_mode') === 'maintenance') {
            abort(403, 'Detail produk belum tersedia selama promosi.');
        }

        // load relasi yang dibutuhkan oleh view
        $product->load(['keypoints', 'packages.details']);

        // paket aktif + detail aktif, berurutan
        $packages = $product->packages()
            ->where('is_enabled', true)
            ->with(['details' => fn($q) => $q->where('is_active', true)->orderBy('price')])
            ->orderBy('id')
            ->get();

        return view('front.details', compact('product', 'packages'));
    }

    public function products(Request $request)
    {
        $query = Product::with(['packages.details']);

        // Filter berdasarkan platform/nama produk
        if ($request->filled('platform') && $request->platform !== 'all') {
            $query->where('name', 'like', '%' . $request->platform . '%');
        }

        // Filter best seller
        if ($request->filled('best_seller') && $request->best_seller === '1') {
            $query->where('is_popular', true);
        }

        // Search with advanced keyword mapping and prioritization
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $searchLower = strtolower(trim($searchTerm));

            // Get keyword mapping from config
            $keywordMap = config('search-keywords.keyword_map', []);

            $matchedProducts = [];
            $exactMatches = [];
            $partialMatches = [];

            // 1. Check for exact keyword matches (longest to shortest for better accuracy)
            $keywords = array_keys($keywordMap);
            usort($keywords, function ($a, $b) {
                return strlen($b) - strlen($a); // Sort by length descending
            });

            foreach ($keywords as $keyword) {
                if (strpos($searchLower, $keyword) !== false) {
                    $products = $keywordMap[$keyword];

                    // If keyword is exact match or very specific, prioritize
                    if ($searchLower === $keyword || strlen($keyword) > 10) {
                        $exactMatches = array_merge($exactMatches, $products);
                    } else {
                        $partialMatches = array_merge($partialMatches, $products);
                    }
                }
            }

            // Combine matches with exact matches first
            $matchedProducts = array_unique(array_merge($exactMatches, $partialMatches));

            if (!empty($matchedProducts)) {
                // Build query with smart prioritization
                $query->where(function ($q) use ($matchedProducts, $searchTerm, $exactMatches) {
                    // First priority: exact matches from config
                    if (!empty($exactMatches)) {
                        foreach (array_unique($exactMatches) as $product) {
                            $q->orWhere('name', 'like', '%' . $product . '%');
                        }
                    }

                    // Second priority: partial matches from config
                    foreach ($matchedProducts as $product) {
                        if (!in_array($product, $exactMatches)) {
                            $q->orWhere('name', 'like', '%' . $product . '%');
                        }
                    }

                    // Third priority: original search term (fallback)
                    $q->orWhere('name', 'like', '%' . $searchTerm . '%');
                });

                // Order by relevance: exact matches first
                if (!empty($exactMatches)) {
                    $query->orderByRaw("CASE 
                        WHEN LOWER(name) LIKE '%" . strtolower($exactMatches[0] ?? '') . "%' THEN 1
                        ELSE 2
                    END");
                }
            } else {
                // No keyword match - default search by name
                $query->where('name', 'like', '%' . $searchTerm . '%');
            }
        }        // Pagination
        $products = $query->latest()->paginate(12)->appends($request->query());

        // Ambil semua platform unik untuk filter
        $platforms = Product::select('name')->distinct()->orderBy('name')->get();

        // Ambil coupon promo aktif
        $promoCoupon = \App\Models\Coupon::currentlyActive()
            ->where('is_featured', true)
            ->with('products:id,name')
            ->latest('updated_at')
            ->first();

        if (!$promoCoupon) {
            $promoCoupon = \App\Models\Coupon::currentlyActive()->with('products:id,name')->latest('updated_at')->first();
        }

        return view('front.products.index', compact('products', 'platforms', 'promoCoupon'));
    }

    /**
     * Generate dynamic sitemap.xml for SEO
     * URL: /sitemap.xml
     */
    public function sitemap()
    {
        // Get all products with slug (no is_enabled check since column doesn't exist)
        $products = \App\Models\Product::select('slug', 'updated_at')
            ->whereNotNull('slug')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()
            ->view('sitemap', compact('products'))
            ->header('Content-Type', 'text/xml');
    }
}
