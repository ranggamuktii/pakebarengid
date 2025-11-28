<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductKeypoint;
use App\Models\ProductPackage;
use App\Models\ProductPackageDetail;
use App\Models\ProductSubscription;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FullProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ProductKeypoint::truncate();
        ProductPackageDetail::truncate();
        ProductPackage::truncate();
        ProductSubscription::truncate();
        Product::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Helper: map durasi string ke enum DB
        $durationMap = [
            'hari' => 'day',
            'bulan' => 'month',
            'jam' => 'hour',
            'minggu' => 'week',
            'tahun' => 'year',
            'lifetime' => 'lifetime',
        ];

        $products = [
            [
                'slug' => 'netflix',
                'name' => 'Netflix',
                'thumbnail' => 'products/netflix.png',
                'photo' => 'products/netflix-cover.png',
                'about' => 'Platform streaming dengan perpustakaan film, serial, dokumenter, dan konten original pemenang penghargaan.',
                'tagline' => 'Nonton apa pun, kapan pun',
                'is_popular' => true,
                'enable_patungan' => 1,
                'enable_private' => 1,
                'keypoints' => [
                    'Bisa nonton di 4 perangkat sekaligus',
                    'Kualitas hingga 4K HDR',
                    'Bebas iklan',
                    'Download offline',
                ],
                'packages' => [
                    [
                        'name' => 'Sharing 1P1U',
                        'type' => 'patungan',
                        'is_enabled' => 1,
                        'is_default' => 1,
                        'sort_order' => 1,
                        'is_popular' => 1,
                        'is_private' => 0,
                        'pricings' => [
                            ['duration' => '1 hari', 'price' => 5000],
                            ['duration' => '3 hari', 'price' => 8000],
                            ['duration' => '7 hari', 'price' => 15000],
                            ['duration' => '1 bulan', 'price' => 35000],
                            ['duration' => '2 bulan', 'price' => 65000],
                            ['duration' => '3 bulan', 'price' => 90000],
                        ],
                    ],
                    [
                        'name' => 'Sharing 1P2U',
                        'type' => 'patungan',
                        'is_enabled' => 1,
                        'is_default' => 0,
                        'sort_order' => 2,
                        'is_popular' => 0,
                        'is_private' => 0,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 29000],
                            ['duration' => '2 bulan', 'price' => 38000],
                            ['duration' => '3 bulan', 'price' => 55000],
                        ],
                    ],
                    [
                        'name' => 'Semi Private',
                        'type' => 'private',
                        'is_enabled' => 1,
                        'is_default' => 0,
                        'sort_order' => 3,
                        'is_popular' => 0,
                        'is_private' => 1,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 42000],
                            ['duration' => '2 bulan', 'price' => 78000],
                            ['duration' => '3 bulan', 'price' => 120000],
                        ],
                    ],
                    [
                        'name' => 'Private Profile',
                        'type' => 'private',
                        'is_enabled' => 1,
                        'is_default' => 0,
                        'sort_order' => 4,
                        'is_popular' => 0,
                        'is_private' => 1,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 140000],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'youtube',
                'name' => 'YouTube',
                'thumbnail' => 'products/youtube.png',
                'photo' => 'products/youtube-cover.png',
                'about' => 'YouTube bebas iklan dengan pemutaran latar, unduhan, dan akses YouTube Music.',
                'tagline' => 'YouTube tanpa gangguan',
                'is_popular' => true,
                'enable_patungan' => 1,
                'enable_private' => 1,
                'keypoints' => [
                    'Bebas iklan',
                    'Akses YouTube Music',
                    'Pemutaran latar',
                ],
                'packages' => [
                    [
                        'name' => 'Famplan',
                        'type' => 'patungan',
                        'is_enabled' => 1,
                        'is_default' => 1,
                        'sort_order' => 1,
                        'is_popular' => 1,
                        'is_private' => 0,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 10000],
                            ['duration' => '2 bulan', 'price' => 15000],
                        ],
                    ],
                    [
                        'name' => 'Indplan',
                        'type' => 'private',
                        'is_enabled' => 1,
                        'is_default' => 0,
                        'sort_order' => 2,
                        'is_popular' => 0,
                        'is_private' => 1,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 18000],
                            ['duration' => '2 bulan', 'price' => 25000],
                            ['duration' => '3 bulan', 'price' => 35000],
                        ],
                    ],
                    [
                        'name' => 'Mixplan',
                        'type' => 'private',
                        'is_enabled' => 1,
                        'is_default' => 0,
                        'sort_order' => 3,
                        'is_popular' => 0,
                        'is_private' => 1,
                        'pricings' => [
                            ['duration' => '3 bulan', 'price' => 22000],
                            ['duration' => '5 bulan', 'price' => 32000],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'apple-music',
                'name' => 'Apple Music',
                'thumbnail' => 'products/apple-music.png',
                'photo' => 'products/apple-music-cover.png',
                'about' => 'Streaming musik dengan kualitas tinggi dan integrasi penuh dengan ekosistem Apple.',
                'tagline' => 'Musik tanpa batas, Apple style',
                'is_popular' => true,
                'enable_patungan' => 1,
                'enable_private' => 1,
                'keypoints' => [
                    'Hi-Res Audio',
                    'Integrasi Apple',
                    'Playlist kurasi',
                ],
                'packages' => [
                    [
                        'name' => 'Individual',
                        'type' => 'private',
                        'is_enabled' => 1,
                        'is_default' => 1,
                        'sort_order' => 1,
                        'is_popular' => 1,
                        'is_private' => 1,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 15000],
                            ['duration' => '3 bulan', 'price' => 40000],
                        ],
                    ],
                    [
                        'name' => 'Family',
                        'type' => 'patungan',
                        'is_enabled' => 1,
                        'is_default' => 0,
                        'sort_order' => 2,
                        'is_popular' => 0,
                        'is_private' => 0,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 25000],
                            ['duration' => '3 bulan', 'price' => 70000],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'duolingo',
                'name' => 'Duolingo',
                'thumbnail' => 'products/duolingo.png',
                'photo' => 'products/duolingo-cover.png',
                'about' => 'Belajar bahasa asing dengan metode gamifikasi dan latihan harian.',
                'tagline' => 'Belajar bahasa jadi seru',
                'is_popular' => true,
                'enable_patungan' => 1,
                'enable_private' => 1,
                'keypoints' => [
                    'Latihan harian',
                    'Bahasa beragam',
                    'Leaderboard',
                ],
                'packages' => [
                    [
                        'name' => 'Super',
                        'type' => 'private',
                        'is_enabled' => 1,
                        'is_default' => 1,
                        'sort_order' => 1,
                        'is_popular' => 1,
                        'is_private' => 1,
                        'pricings' => [
                            ['duration' => '1 bulan', 'price' => 35000],
                            ['duration' => '3 bulan', 'price' => 90000],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($products as $prod) {
            $product = Product::create([
                'slug' => $prod['slug'],
                'name' => $prod['name'],
                'thumbnail' => $prod['thumbnail'],
                'photo' => $prod['photo'],
                'about' => $prod['about'],
                'tagline' => $prod['tagline'],
                'price' => null,
                'price_per_person' => null,
                'duration' => null,
                'capacity' => null,
                'is_popular' => $prod['is_popular'],
                'popular_detail_id' => null,
                'enable_patungan' => $prod['enable_patungan'],
                'enable_private' => $prod['enable_private'],
                'deleted_at' => null,
            ]);

            foreach ($prod['keypoints'] as $point) {
                ProductKeypoint::create([
                    'product_id' => $product->id,
                    'name' => $point,
                ]);
            }

            foreach ($prod['packages'] as $pkg) {
                $package = ProductPackage::create([
                    'product_id' => $product->id,
                    'name' => $pkg['name'],
                    'type' => $pkg['type'],
                    'is_enabled' => $pkg['is_enabled'],
                    'is_default' => $pkg['is_default'],
                    'sort_order' => $pkg['sort_order'],
                    'price_per_seat' => $pkg['price_per_seat'] ?? null,
                    'price_total' => $pkg['price_total'] ?? null,
                    'seats' => $pkg['seats'] ?? null,
                    'duration_value' => $pkg['duration_value'] ?? null,
                    'duration_unit' => $pkg['duration_unit'] ?? null,
                    'is_popular' => $pkg['is_popular'],
                    'is_private' => $pkg['is_private'],
                ]);
                foreach ($pkg['pricings'] as $pricing) {
                    // Parse durasi
                    $matches = [];
                    preg_match('/(\\d+|lifetime)/i', $pricing['duration'], $valMatch);
                    preg_match('/(hari|bulan|jam|minggu|tahun|lifetime)/i', $pricing['duration'], $unitMatch);
                    $duration_value = isset($valMatch[1]) && strtolower($valMatch[1]) !== 'lifetime' ? (int)$valMatch[1] : (strtolower($pricing['duration']) === 'lifetime' ? null : 1);
                    $duration_unit = isset($unitMatch[1]) ? $durationMap[strtolower($unitMatch[1])] ?? null : null;
                    if (strtolower($pricing['duration']) === 'lifetime') {
                        $duration_unit = 'lifetime';
                    }
                    ProductPackageDetail::create([
                        'product_package_id' => $package->id,
                        'duration_value' => $duration_value,
                        'duration_unit' => $duration_unit,
                        'price' => (int)str_replace('k', '000', strtolower($pricing['price'])),
                        'is_popular' => $pkg['is_popular'],
                        'is_active' => 1,
                    ]);
                }
            }
        }

        foreach ($products as $prod) {
            $product = Product::create([
                'slug' => $prod['slug'],
                'name' => $prod['name'],
                'thumbnail' => $prod['thumbnail'],
                'photo' => $prod['photo'],
                'about' => $prod['about'],
                'tagline' => $prod['tagline'],
                'price' => null,
                'price_per_person' => null,
                'duration' => null,
                'capacity' => null,
                'is_popular' => $prod['is_popular'],
                'popular_detail_id' => null,
                'enable_patungan' => $prod['enable_patungan'],
                'enable_private' => $prod['enable_private'],
                'deleted_at' => null,
            ]);

            foreach ($prod['keypoints'] as $point) {
                ProductKeypoint::create([
                    'product_id' => $product->id,
                    'name' => $point,
                ]);
            }

            foreach ($prod['packages'] as $pkg) {
                $package = ProductPackage::create([
                    'product_id' => $product->id,
                    'name' => $pkg['name'],
                    'type' => $pkg['type'],
                    'is_enabled' => $pkg['is_enabled'],
                    'is_default' => $pkg['is_default'],
                    'sort_order' => $pkg['sort_order'],
                    'price_per_seat' => $pkg['price_per_seat'] ?? null,
                    'price_total' => $pkg['price_total'] ?? null,
                    'seats' => $pkg['seats'] ?? null,
                    'duration_value' => $pkg['duration_value'] ?? null,
                    'duration_unit' => $pkg['duration_unit'] ?? null,
                    'is_popular' => $pkg['is_popular'],
                    'is_private' => $pkg['is_private'],
                ]);
                // Sudah digantikan oleh pricings di atas
            }
        }
    }
}
