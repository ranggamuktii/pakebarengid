#!/bin/bash

# Vercel Build Script
set -e

echo "🔨 Starting Vercel build process..."

# Install Composer dependencies (production only)
echo "📦 Installing Composer dependencies..."
composer install --optimize-autoloader --no-dev --prefer-dist --no-interaction

# Install NPM dependencies
echo "📦 Installing NPM dependencies..."
npm ci

# Build frontend assets with Vite
echo "🎨 Building frontend assets..."
npm run build

# Ensure required directories exist
echo "📁 Creating required directories..."
mkdir -p bootstrap/cache
mkdir -p storage/framework/{sessions,views,cache}
mkdir -p storage/logs

# Set permissions
echo "🔐 Setting permissions..."
chmod -R 755 storage bootstrap/cache

# Clear and optimize Laravel (without config cache for env vars)
echo "⚡ Optimizing Laravel..."
php artisan clear-compiled
php artisan view:clear
php artisan route:clear

# Don't cache config in build time - it needs env vars at runtime
# php artisan config:cache
# php artisan route:cache

echo "✅ Build completed successfully!"
