<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class StreamingProductsSeeder extends Seeder
{
    /**
     * Seed the application's default streaming products.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Netflix',
                'slug' => 'netflix',
                'thumbnail' => 'products/netflix-thumb.png',
                'photo' => 'products/netflix-cover.png',
                'about' => 'Platform streaming dengan katalog film, serial, dokumenter, dan konten original yang diperbarui setiap minggu.',
                'tagline' => 'Nonton apa pun, kapan pun',
            ],
            [
                'name' => 'Spotify Premium',
                'slug' => 'spotify-premium',
                'thumbnail' => 'products/spotify-thumb.png',
                'photo' => 'products/spotify-cover.png',
                'about' => 'Streaming musik bebas iklan, playlist kolaboratif, mode offline, dan dukungan multi perangkat.',
                'tagline' => 'Musik tanpa batas',
            ],
            [
                'name' => 'Disney+ Hotstar',
                'slug' => 'disney-plus',
                'thumbnail' => 'products/disney-thumb.png',
                'photo' => 'products/disney-cover.png',
                'about' => 'Konten Disney, Pixar, Marvel, Star Wars, dan National Geographic lengkap dengan profil anak.',
                'tagline' => 'Magis di rumahmu',
            ],
            [
                'name' => 'YouTube Premium',
                'slug' => 'youtube-premium',
                'thumbnail' => 'products/youtube-thumb.png',
                'photo' => 'products/youtube-cover.png',
                'about' => 'YouTube bebas iklan dengan pemutaran latar, unduhan, dan akses YouTube Music.',
                'tagline' => 'YouTube tanpa gangguan',
            ],
            [
                'name' => 'Amazon Prime Video',
                'slug' => 'amazon-prime',
                'thumbnail' => 'products/prime-thumb.png',
                'photo' => 'products/prime-cover.png',
                'about' => 'Serial dan film original Amazon dengan opsi unduh dan kualitas tinggi di banyak perangkat.',
                'tagline' => 'Tontonan premium setiap hari',
            ],
            [
                'name' => 'Apple TV+',
                'slug' => 'apple-tv-plus',
                'thumbnail' => 'products/appletv-thumb.png',
                'photo' => 'products/appletv-cover.png',
                'about' => 'Konten original Apple dengan dukungan 4K HDR dan Spatial Audio.',
                'tagline' => 'Cerita original kelas dunia',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                array_merge($product, [
                    'price' => null,
                    'price_per_person' => null,
                    'duration' => null,
                    'capacity' => null,
                    'enable_patungan' => true,
                    'enable_private' => true,
                    'is_popular' => true,
                ])
            );
        }
    }
}
