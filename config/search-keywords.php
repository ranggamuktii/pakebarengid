<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Search Keyword Mapping Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi ini digunakan untuk memetakan kata kunci pencarian umum
    | ke nama produk yang sebenarnya untuk meningkatkan SEO dan user experience.
    |
    | Format: 'keyword' => ['product1', 'product2', ...]
    |
    */

    'keyword_map' => [
        // === COMMERCIAL INTENT KEYWORDS ===
        // Jual/Beli Related
        'jual' => ['netflix', 'spotify', 'youtube', 'disney', 'canva', 'viu'],
        'beli' => ['netflix', 'spotify', 'youtube', 'disney', 'canva', 'viu'],
        'jual akun' => ['netflix', 'spotify', 'youtube', 'disney', 'canva', 'viu'],
        'beli akun' => ['netflix', 'spotify', 'youtube', 'disney', 'canva', 'viu'],
        'jual beli' => ['netflix', 'spotify', 'youtube', 'disney', 'canva'],
        'website jual beli' => ['netflix', 'spotify', 'youtube', 'disney'],
        'reseller' => ['netflix', 'spotify', 'youtube', 'disney'],
        'supplier' => ['netflix', 'spotify', 'youtube', 'disney'],
        'distributor' => ['netflix', 'spotify', 'youtube', 'disney'],
        'tangan pertama' => ['netflix', 'spotify', 'youtube', 'disney'],

        // Service Related
        'jasa' => ['netflix', 'spotify', 'youtube', 'disney', 'canva'],
        'upgrade' => ['youtube', 'canva', 'spotify'],
        'cara' => ['netflix', 'spotify', 'youtube'],
        'cara beli' => ['netflix', 'spotify', 'youtube', 'disney'],
        'cara langganan' => ['netflix', 'spotify', 'youtube'],

        // === PRODUCT QUALITY KEYWORDS ===
        // Trust & Guarantee
        'terpercaya' => ['netflix', 'spotify', 'youtube', 'disney'],
        'legal' => ['netflix', 'spotify', 'youtube', 'disney', 'canva'],
        'aman' => ['netflix', 'spotify', 'youtube', 'disney'],
        'garansi' => ['netflix', 'spotify', 'youtube', 'disney'],
        'anti hold' => ['netflix'],
        'support' => ['netflix', 'spotify', 'youtube', 'disney'],

        // === PRICING KEYWORDS ===
        'murah' => ['netflix', 'spotify', 'youtube', 'disney', 'viu', 'canva'],
        'harga' => ['netflix', 'spotify', 'youtube', 'disney'],
        'promo' => ['netflix', 'spotify', 'youtube', 'disney'],
        'hemat' => ['netflix', 'spotify', 'youtube', 'disney'],
        'terjangkau' => ['netflix', 'spotify', 'youtube', 'disney'],
        'selamanya' => ['spotify', 'canva'],
        'lifetime' => ['canva', 'spotify'],
        'setahun' => ['netflix', 'disney', 'spotify'],

        // === SHARING KEYWORDS ===
        'akun sharing' => ['netflix', 'spotify', 'youtube', 'disney', 'viu', 'canva'],
        'sharing' => ['netflix', 'spotify', 'youtube', 'disney', 'viu', 'canva'],
        'share' => ['netflix', 'spotify', 'youtube', 'disney', 'viu', 'canva'],
        'akun bersama' => ['netflix', 'spotify', 'youtube', 'disney'],
        'patungan' => ['netflix', 'spotify', 'youtube', 'disney', 'viu', 'canva'],
        'pake bareng' => ['netflix', 'spotify', 'youtube', 'disney'],
        'bareng' => ['netflix', 'spotify', 'youtube', 'disney'],

        // === SUBSCRIPTION KEYWORDS ===
        'premium' => ['spotify', 'youtube', 'canva', 'grammarly', 'netflix', 'viu'],
        'akun premium' => ['netflix', 'spotify', 'youtube', 'disney', 'canva'],
        'langganan' => ['netflix', 'spotify', 'youtube', 'disney', 'viu'],
        'subscription' => ['netflix', 'spotify', 'youtube', 'disney'],

        // === NETFLIX SPECIFIC ===
        'netflix' => ['netflix'],
        'netplix' => ['netflix'],
        'netlix' => ['netflix'],
        'jual netflix' => ['netflix'],
        'beli netflix' => ['netflix'],
        'jual akun netflix' => ['netflix'],
        'netflix murah' => ['netflix'],
        'netflix sharing' => ['netflix'],
        'netflix anti hold' => ['netflix'],
        'netflix 1 device' => ['netflix'],
        'nonton' => ['netflix', 'disney', 'viu', 'hbo'],
        'film' => ['netflix', 'disney', 'viu', 'hbo'],
        'series' => ['netflix', 'disney', 'viu'],
        'drakor' => ['netflix', 'viu', 'disney'],
        'tanpa kartu' => ['netflix', 'spotify', 'youtube'],
        'tanpa kartu kredit' => ['netflix', 'spotify', 'youtube'],

        // === SPOTIFY SPECIFIC ===
        'spotify' => ['spotify'],
        'spotifi' => ['spotify'],
        'jual spotify' => ['spotify'],
        'beli spotify' => ['spotify'],
        'spotify premium' => ['spotify'],
        'spotify murah' => ['spotify'],
        'spotify selamanya' => ['spotify'],
        'spotify garansi' => ['spotify'],
        'musik' => ['spotify', 'apple music', 'youtube'],
        'lagu' => ['spotify', 'apple music'],

        // === YOUTUBE SPECIFIC ===
        'youtube' => ['youtube'],
        'youtube premium' => ['youtube'],
        'yt' => ['youtube'],
        'youtube premium family' => ['youtube'],
        'upgrade youtube' => ['youtube'],
        'via invite' => ['youtube'],
        'tanpa iklan' => ['youtube', 'spotify'],
        'video' => ['youtube', 'netflix', 'disney'],

        // === CANVA SPECIFIC ===
        'canva' => ['canva'],
        'canva pro' => ['canva'],
        'canva pro lifetime' => ['canva'],
        'canva pro legal' => ['canva'],
        'canva tim' => ['canva'],
        'design' => ['canva'],
        'desain' => ['canva'],

        // === DISNEY SPECIFIC ===
        'disney' => ['disney'],
        'disney plus' => ['disney'],
        'disney+' => ['disney'],
        'hotstar' => ['disney'],
        'disney hotstar' => ['disney'],
        'marvel' => ['disney'],

        // === OTHER PRODUCTS ===
        'viu' => ['viu'],
        'viu premium' => ['viu'],
        'grammarly' => ['grammarly'],
        'grammarly premium' => ['grammarly'],
        'mahasiswa' => ['grammarly', 'canva', 'spotify'],
        'chatgpt' => ['chatgpt'],
        'chatgpt plus' => ['chatgpt'],
        'zoom' => ['zoom'],
        'zoom pro' => ['zoom'],
        'microsoft 365' => ['microsoft'],
        'microsoft' => ['microsoft'],
        'google drive' => ['google'],
        'drive unlimited' => ['google'],
        'vpn' => ['vpn'],
        'vpn premium' => ['vpn'],
        'prime video' => ['amazon'],
        'amazon' => ['amazon'],
        'support tv' => ['netflix', 'disney', 'viu', 'amazon'],
        'apple music' => ['apple music'],
        'hbo' => ['hbo'],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO Keywords for Meta Tags
    |--------------------------------------------------------------------------
    |
    | Daftar kata kunci SEO yang digunakan untuk meta tags
    |
    */
    'seo_keywords' => [
        // Primary Keywords
        'akun sharing',
        'akun premium',
        'jual akun netflix',
        'beli spotify murah',
        'canva pro',
        'youtube premium',

        // Commercial Intent
        'jual akun premium',
        'beli akun premium',
        'website jual beli akun premium',
        'reseller akun premium terpercaya',
        'supplier akun premium',
        'distributor akun digital',

        // Netflix Keywords
        'netflix murah',
        'jual netflix',
        'jual akun netflix sharing',
        'netflix anti hold',
        'akun sharing netflix',
        'patungan netflix',
        'langganan netflix murah',
        'cara beli netflix tanpa kartu kredit',

        // Spotify Keywords
        'spotify premium murah',
        'jual spotify',
        'akun sharing spotify',
        'spotify premium selamanya',
        'spotify garansi selamanya',
        'cara beli spotify tanpa kartu',

        // YouTube Keywords
        'youtube premium murah',
        'youtube premium family',
        'upgrade youtube premium murah',
        'youtube premium via invite',

        // Canva Keywords
        'canva pro lifetime',
        'jual canva pro legal',
        'canva pro tim',
        'jasa upgrade canva pro',

        // Disney Keywords
        'disney hotstar',
        'disney plus murah',
        'harga disney hotstar setahun',

        // Other Products
        'jual chatgpt plus',
        'akun zoom pro',
        'viu premium murah',
        'microsoft 365',
        'google drive unlimited',
        'vpn premium murah',
        'prime video support tv',
        'grammarly premium mahasiswa',

        // Trust Keywords
        'akun sharing legal',
        'akun premium terpercaya',
        'garansi selamanya',
        'anti hold',

        // Generic
        'patungan akun premium',
        'share akun premium',
        'akun bersama',
        'subscription sharing',
        'pakebareng',
    ],

    /*
    |--------------------------------------------------------------------------
    | Product Synonyms
    |--------------------------------------------------------------------------
    |
    | Sinonim untuk nama produk yang membantu dalam pencarian
    |
    */
    'product_synonyms' => [
        'netflix' => ['netplix', 'netlix', 'neftlix', 'nonton'],
        'spotify' => ['spotifi', 'music', 'musik', 'lagu'],
        'youtube' => ['yt', 'you tube', 'youtube premium', 'video'],
        'disney' => ['disney+', 'disney plus', 'hotstar', 'disney+ hotstar'],
        'viu' => ['viu premium', 'drakor'],
        'canva' => ['canva pro', 'design', 'desain'],
    ],
];
