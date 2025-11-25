#!/bin/bash

# Script untuk generate environment variables untuk Vercel
# Run: bash generate-vercel-env.sh

echo "================================================"
echo "🔐 VERCEL ENVIRONMENT VARIABLES"
echo "================================================"
echo ""
echo "Copy semua ini ke Vercel Dashboard → Settings → Environment Variables"
echo ""
echo "⚠️  IMPORTANT: Ganti nilai yang masih placeholder!"
echo ""

# Generate APP_KEY
APP_KEY=$(php artisan key:generate --show 2>/dev/null || echo "base64:YOUR_KEY_HERE")

cat << EOF
# ========================================
# APPLICATION
# ========================================
APP_NAME=Pakebareng
APP_ENV=production
APP_KEY=$APP_KEY
APP_DEBUG=false
APP_URL=https://your-domain.vercel.app
APP_IS_SERVERLESS=true

APP_LOCALE=id
APP_FALLBACK_LOCALE=id

# ========================================
# DATABASE (WAJIB!)
# ========================================
DB_CONNECTION=mysql
DB_HOST=your-database-host.com
DB_PORT=3306
DB_DATABASE=pakebareng_production
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# ========================================
# SESSION (WAJIB untuk fix 419!)
# ========================================
SESSION_DRIVER=cookie
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# ========================================
# CACHE & QUEUE
# ========================================
CACHE_STORE=database
QUEUE_CONNECTION=database

# ========================================
# LOGGING
# ========================================
LOG_CHANNEL=stderr
LOG_LEVEL=error

# ========================================
# EMAIL (untuk verification)
# ========================================
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@pakebareng.id
MAIL_FROM_NAME=Pakebareng

# ========================================
# MIDTRANS PAYMENT
# ========================================
MIDTRANS_SERVER_KEY=your-production-server-key
MIDTRANS_CLIENT_KEY=your-production-client-key
MIDTRANS_MERCHANT_ID=your-merchant-id
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_QRIS_ACQUIRER=gopay

# ========================================
# GOOGLE OAUTH (optional)
# ========================================
# GOOGLE_CLIENT_ID=your-client-id
# GOOGLE_CLIENT_SECRET=your-client-secret
# GOOGLE_REDIRECT_URI=https://your-domain.vercel.app/auth/google/callback

EOF

echo ""
echo "================================================"
echo "📝 CHECKLIST:"
echo "================================================"
echo "1. [ ] Copy APP_KEY di atas"
echo "2. [ ] Ganti DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD"
echo "3. [ ] Ganti APP_URL dengan Vercel domain Anda"
echo "4. [ ] Set MAIL_* jika butuh email verification"
echo "5. [ ] Set MIDTRANS_* dengan production keys"
echo "6. [ ] Paste SEMUA ke Vercel Dashboard"
echo "7. [ ] Klik 'Save' untuk setiap variable"
echo "8. [ ] Redeploy!"
echo ""
echo "💡 TIP: Jangan ada spasi atau quotes di value!"
echo "    ✅ BENAR: APP_KEY=$APP_KEY"
echo "    ❌ SALAH: APP_KEY=\"$APP_KEY\""
echo ""
