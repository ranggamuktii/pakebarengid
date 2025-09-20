#!/bin/bash

echo "🚀 Build Dijalankan..."

# 1. Install dependensi Composer
composer install --no-dev --optimize-autoloader

# 2. Install & Build Aset NPM
npm install
npm run build

# 3. Bersihkan cache lama sebelum membuat yang baru
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 4. Buat cache baru untuk produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan icon:cache

php artisan filament:assets

echo "✅ Build Selesai."