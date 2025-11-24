# 🔴 Vercel 500 Error - Troubleshooting Guide

## Build Status: ✅ SUCCESS

## Runtime Status: ❌ 500 SERVER ERROR

Build berhasil (seperti yang terlihat di logs), tapi runtime error 500. Ini 99% karena **environment variables** atau **database connection**.

---

## ✅ LANGKAH TROUBLESHOOTING (URUT!)

### STEP 1: Set Environment Variables WAJIB ⚠️

Buka: **Vercel Dashboard** → **Your Project** → **Settings** → **Environment Variables**

**Copy-paste SEMUA variable ini:**

#### 🔑 Application (WAJIB!)

```
APP_NAME=Pakebareng
APP_ENV=production
APP_KEY=base64:GENERATE_INI_DULU
APP_DEBUG=false
APP_URL=https://your-actual-domain.vercel.app
APP_IS_SERVERLESS=true
```

**IMPORTANT: Generate APP_KEY dulu!**

```bash
# Run di local:
php artisan key:generate --show

# Copy hasil (contoh: base64:abc123...)
# Paste ke Vercel env variables
```

#### 🗄️ Database (WAJIB!)

```
DB_CONNECTION=mysql
DB_HOST=your-database-host.com
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

**NOTE:** Pastikan:

-   ✅ Database sudah dibuat
-   ✅ Host bisa diakses dari internet
-   ✅ Credentials benar
-   ✅ Migrations sudah dijalankan

#### 🍪 Session (WAJIB untuk fix 419!)

```
SESSION_DRIVER=cookie
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

**CRITICAL:** Jangan set `SESSION_DOMAIN` kalau belum custom domain!

#### 📦 Cache & Queue

```
CACHE_STORE=database
QUEUE_CONNECTION=database
```

#### 📧 Email (Optional tapi recommended)

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@pakebareng.id
MAIL_FROM_NAME=Pakebareng
```

#### 💳 Midtrans (Optional)

```
MIDTRANS_SERVER_KEY=your-production-server-key
MIDTRANS_CLIENT_KEY=your-production-client-key
MIDTRANS_MERCHANT_ID=your-merchant-id
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_QRIS_ACQUIRER=gopay
```

#### 🌍 Locale

```
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
```

#### 📊 Logging

```
LOG_CHANNEL=stderr
LOG_LEVEL=error
```

---

### STEP 2: Redeploy Setelah Set Env Vars

Setelah set semua env vars:

1. **Klik "Redeploy"** di Vercel Dashboard
2. **Atau** trigger dengan push kosong:
    ```bash
    git commit --allow-empty -m "Trigger redeploy"
    git push origin main
    ```

---

### STEP 3: Cek Vercel Function Logs

Buka: **Vercel Dashboard** → **Deployments** → **Latest** → **Functions** tab

Cari error message seperti:

-   `SQLSTATE[HY000]` - Database connection failed
-   `No application encryption key` - APP_KEY belum di-set
-   `Class not found` - Autoload issue
-   `file_put_contents` - Permission issue (normal di serverless)

---

### STEP 4: Test Database Connection

**Local test ke production database:**

```bash
# Update .env sementara dengan credentials production
DB_HOST=your-production-host
DB_DATABASE=your-production-db
DB_USERNAME=your-production-user
DB_PASSWORD=your-production-pass

# Test connection
php artisan tinker
# Di tinker:
DB::connection()->getPdo();
# Jika error, credentials salah atau database tidak accessible
```

---

### STEP 5: Run Database Migrations

**Jika database kosong atau belum ada tables:**

```bash
# Point .env ke production database
php artisan migrate --force

# Atau via Vercel CLI (jika installed):
vercel env pull .env.production
php artisan migrate --env=production --force
```

---

## 🔍 Common 500 Error Causes & Solutions

### 1. APP_KEY Not Set

**Error:** `No application encryption key has been specified`
**Solution:**

```bash
php artisan key:generate --show
# Copy ke Vercel env: APP_KEY=base64:...
```

### 2. Database Connection Failed

**Error:** `SQLSTATE[HY000] [2002] Connection refused`
**Solution:**

-   ✅ Check DB credentials
-   ✅ Whitelist Vercel IPs di database firewall
-   ✅ Pastikan database accessible dari public internet

### 3. Missing Tables

**Error:** `Table 'database.users' doesn't exist`
**Solution:**

```bash
php artisan migrate --force
```

### 4. Storage Permission (Normal - Ignore)

**Error:** `file_put_contents(...): failed to open stream`
**Solution:** This is normal in serverless, `/tmp` digunakan otomatis via `bootstrap/app.php`

### 5. Class Not Found

**Error:** `Class 'App\\...' not found`
**Solution:**

-   Di build logs ada warning tentang PSR-4
-   Fix file location atau namespace

---

## 🎯 Quick Fix Checklist

-   [ ] `APP_KEY` generated dan di-set
-   [ ] `APP_ENV=production`
-   [ ] `APP_DEBUG=false`
-   [ ] `APP_URL` sesuai Vercel domain
-   [ ] Database credentials benar
-   [ ] Database bisa diakses dari internet
-   [ ] `SESSION_DRIVER=cookie`
-   [ ] Migrations sudah dijalankan
-   [ ] Redeploy setelah set env vars

---

## 📸 Cara Dapat Error Detail

### Option 1: Vercel Function Logs

1. Dashboard → Deployments → Latest
2. Klik tab "Functions"
3. Cari "api/index.php"
4. Lihat error logs

### Option 2: Temporary Debug Mode

**TEMPORARY ONLY!**

Set di Vercel env:

```
APP_DEBUG=true
```

Redeploy, buka website, lihat error detail.

**JANGAN LUPA MATIKAN!**

```
APP_DEBUG=false
```

---

## 🆘 Apa Yang Harus Dilakukan SEKARANG:

1. **SET ENVIRONMENT VARIABLES** (semua yang di atas)
2. **Generate APP_KEY** dan paste ke Vercel
3. **Pastikan database accessible**
4. **Redeploy**
5. **Check Vercel Function Logs**
6. **Share screenshot error jika masih gagal**

---

**Paling sering:** Lupa set `APP_KEY` atau database credentials salah! 🔑
