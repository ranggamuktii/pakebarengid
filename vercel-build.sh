#!/bin/bash

echo "🚀 Build Dijalankan..."

# 1. Install dependensi Composer
composer install --no-dev --optimize-autoloader

# 2. Install dependensi NPM & build aset (CSS/JS)
npm install
npm run build

# 3. Jalankan optimisasi Laravel untuk produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Build Selesai."