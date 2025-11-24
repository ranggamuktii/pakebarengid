#!/bin/bash

# Vercel Pre-Deployment Script
# Script ini untuk memastikan semua optimasi berjalan sebelum deploy

echo "🚀 Preparing for Vercel deployment..."

# 1. Clear and optimize Laravel
echo "📦 Optimizing Laravel..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# 2. Install dependencies
echo "📥 Installing Composer dependencies..."
composer install --optimize-autoloader --no-dev --prefer-dist

echo "📥 Installing NPM dependencies..."
npm install

# 3. Build frontend assets
echo "🎨 Building frontend assets..."
npm run build

# 4. Optimize for production
echo "⚡ Optimizing for production..."
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Generate manifest if using PWA
# php artisan generate:manifest

echo "✅ Pre-deployment optimization complete!"
echo ""
echo "📋 Next steps:"
echo "1. Make sure environment variables are set in Vercel Dashboard"
echo "2. Run database migrations: php artisan migrate --force"
echo "3. Deploy: git push origin main OR vercel --prod"
echo ""
echo "🔗 Don't forget to update:"
echo "   - APP_URL in Vercel env"
echo "   - SESSION_DOMAIN in Vercel env"
echo "   - Midtrans callback URL"
echo "   - Google OAuth redirect URI"
