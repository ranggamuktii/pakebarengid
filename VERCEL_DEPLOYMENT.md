# 🚀 Deployment Guide untuk Vercel

## Masalah yang Diperbaiki

-   ✅ Error 404 pada route verify-email dan auth routes
-   ✅ Error 419 (CSRF Token Mismatch) pada login/register
-   ✅ Session tidak berfungsi di serverless environment
-   ✅ Routing tidak optimal
-   ✅ Security headers

## Perubahan yang Dilakukan

### 1. **vercel.json** - Konfigurasi Routing

-   ✅ Routing lebih specific untuk static assets (build, css, js, images, etc)
-   ✅ Cache headers untuk static assets (1 year)
-   ✅ Security headers (X-Frame-Options, X-Content-Type-Options, etc)
-   ✅ Max duration 30 seconds untuk PHP functions
-   ✅ Environment variable `APP_IS_SERVERLESS=true`

### 2. **api/index.php** - Entry Point

-   ✅ Set environment variable untuk serverless detection
-   ✅ Proper bootstrapping untuk Vercel

### 3. **config/session.php** - Session Configuration

-   ✅ Otomatis menggunakan `cookie` driver di serverless environment
-   ✅ `SESSION_SECURE_COOKIE=true` untuk HTTPS
-   ✅ `SESSION_SAME_SITE=none` untuk production (jika perlu cross-domain)

### 4. **bootstrap/app.php** - Sudah OK

-   ✅ Sudah ada konfigurasi untuk serverless dengan `/tmp` directory

## 📋 Langkah Deployment ke Vercel

### Step 1: Build Assets Lokal

```bash
npm install
npm run build
```

### Step 2: Setup Environment Variables di Vercel Dashboard

Buka **Vercel Dashboard** > Project > **Settings** > **Environment Variables**

Tambahkan semua variable dari `.env.production.example`:

#### WAJIB:

```
APP_NAME=Pakebareng
APP_ENV=production
APP_KEY=[Generate dengan: php artisan key:generate --show]
APP_DEBUG=false
APP_URL=https://your-actual-domain.vercel.app
APP_IS_SERVERLESS=true

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

SESSION_DRIVER=cookie
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=none
SESSION_DOMAIN=.your-actual-domain.vercel.app

MIDTRANS_SERVER_KEY=your-key
MIDTRANS_CLIENT_KEY=your-key
MIDTRANS_MERCHANT_ID=your-id
MIDTRANS_IS_PRODUCTION=true

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=noreply@pakebareng.id
```

### Step 3: Database Migration

**PENTING:** Jalankan migration di database production:

```bash
# Dari lokal, pointing ke production database
php artisan migrate --force

# Atau gunakan database management tool (phpMyAdmin, TablePlus, etc)
```

### Step 4: Build & Deploy

#### Opsi A: Git Push (Recommended)

```bash
git add .
git commit -m "Configure for Vercel deployment"
git push origin main
```

Vercel akan auto-deploy.

#### Opsi B: Vercel CLI

```bash
vercel --prod
```

### Step 5: Post-Deployment Setup

1. **Link Storage (jika perlu public uploads)**

    - Untuk serverless, gunakan cloud storage (S3, Cloudinary, etc)
    - Atau gunakan Vercel Blob Storage

2. **Setup Custom Domain** (optional)

    - Vercel Dashboard > Domains > Add Domain
    - Update `APP_URL` dan `SESSION_DOMAIN`

3. **Test Critical Features**
    - ✅ Homepage load
    - ✅ Register new user
    - ✅ Email verification
    - ✅ Login
    - ✅ Logout
    - ✅ Product detail
    - ✅ Booking flow
    - ✅ Payment (Midtrans)

## 🔧 Troubleshooting

### Masalah: Masih 419 CSRF Error

**Solusi:**

1. Pastikan `SESSION_DOMAIN` di Vercel sesuai dengan domain (gunakan `.` prefix untuk subdomain):

    ```
    SESSION_DOMAIN=.yourdomain.vercel.app
    ```

2. Pastikan `SESSION_SECURE_COOKIE=true` untuk HTTPS

3. Clear browser cookies dan coba lagi

### Masalah: 404 pada route tertentu

**Solusi:**

1. Check `vercel.json` sudah ter-deploy dengan benar
2. Pastikan routing order benar (static files dulu, baru catch-all)
3. Check Vercel logs: Dashboard > Deployments > View Function Logs

### Masalah: Session tidak persist

**Solusi:**

1. Pastikan `SESSION_DRIVER=cookie` di production
2. Pastikan `SESSION_ENCRYPT=true`
3. Pastikan `SESSION_DOMAIN` benar
4. Pastikan cookie tidak di-block browser (check SameSite setting)

### Masalah: Email verification tidak jalan

**Solusi:**

1. Pastikan `MAIL_*` variables sudah benar
2. Test email sending:
    ```bash
    php artisan tinker
    Mail::raw('Test', function($m) { $m->to('test@test.com')->subject('Test'); });
    ```
3. Check mail logs di provider (Gmail, SendGrid, etc)

### Masalah: Midtrans payment failed

**Solusi:**

1. Pastikan `MIDTRANS_IS_PRODUCTION=true`
2. Pastikan menggunakan production keys
3. Check Midtrans dashboard untuk error logs
4. Pastikan callback URL di Midtrans setting benar:
    ```
    https://yourdomain.vercel.app/midtrans/notify
    ```

## 🎯 Optimasi Production

### 1. Enable OpCache (sudah di vercel-php)

### 2. Minify assets (sudah di vite build)

### 3. Use CDN untuk assets (optional)

### 4. Setup monitoring (Vercel Analytics, Sentry, etc)

## 📊 Monitoring

### Check Logs

```bash
vercel logs [deployment-url]
```

### Vercel Dashboard

-   Real-time function logs
-   Error tracking
-   Performance metrics
-   Bandwidth usage

## 🔐 Security Checklist

-   ✅ `APP_DEBUG=false` di production
-   ✅ `APP_ENV=production`
-   ✅ Strong `APP_KEY` (32 characters)
-   ✅ `SESSION_SECURE_COOKIE=true`
-   ✅ Security headers di `vercel.json`
-   ✅ HTTPS only (Vercel default)
-   ✅ Database credentials aman (tidak di git)
-   ✅ API keys di environment variables

## 📝 Catatan Penting

1. **Jangan commit `.env` file** - Gunakan Vercel Environment Variables
2. **Session Driver**: Harus `cookie` atau `database`, tidak bisa `file` di serverless
3. **File Uploads**: Gunakan cloud storage, bukan local storage
4. **Cron Jobs**: Vercel tidak support cron, gunakan Vercel Cron atau external service
5. **Cache**: Gunakan `database` atau `redis`, bukan `file`

## 🆘 Butuh Bantuan?

-   Vercel Docs: https://vercel.com/docs
-   Laravel on Vercel: https://github.com/vercel-community/php
-   Vercel Support: https://vercel.com/support

---

**Deployment Date:** $(date)
**Laravel Version:** $(php artisan --version)
**PHP Version:** $(php -v | head -n 1)
