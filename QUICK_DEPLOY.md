# 🚀 Quick Start - Deploy to Vercel

Panduan cepat untuk deploy Pakebareng ke Vercel dalam 5 langkah.

## 📚 Dokumentasi Lengkap

-   📖 [VERCEL_DEPLOYMENT.md](VERCEL_DEPLOYMENT.md) - Panduan lengkap deployment
-   🔐 [VERCEL_ENV_VARIABLES.md](VERCEL_ENV_VARIABLES.md) - Referensi environment variables
-   ✅ [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) - Checklist sebelum deploy

## ⚡ Quick Deploy (5 Steps)

### Step 1: Prepare Code

```bash
npm install
npm run build
```

### Step 2: Setup Vercel

```bash
# Install Vercel CLI (if not installed)
npm i -g vercel

# Login to Vercel
vercel login

# Link project
vercel link
```

### Step 3: Set Environment Variables

Buka Vercel Dashboard dan set minimal variables ini:

**WAJIB untuk fix 404/419:**

```
APP_KEY=base64:... (generate: php artisan key:generate --show)
APP_URL=https://your-project.vercel.app
APP_DEBUG=false
APP_IS_SERVERLESS=true

SESSION_DRIVER=cookie
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_DOMAIN=.your-project.vercel.app

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-pass
```

**Lengkapnya:** Lihat [VERCEL_ENV_VARIABLES.md](VERCEL_ENV_VARIABLES.md)

### Step 4: Migrate Database

```bash
# Update .env temporarily to point to production DB
php artisan migrate --force
```

### Step 5: Deploy!

```bash
git add .
git commit -m "Ready for production"
git push origin main
```

Atau:

```bash
vercel --prod
```

## ✅ Verify Deployment

```bash
# Test endpoints
curl https://your-project.vercel.app
curl https://your-project.vercel.app/login
curl https://your-project.vercel.app/register

# Or use verification script
bash deploy-verify.sh https://your-project.vercel.app
```

## 🎯 Test Critical Features

1. ✅ Register akun baru
2. ✅ Email verification
3. ✅ Login
4. ✅ Browse products
5. ✅ Booking & payment
6. ✅ Dashboard
7. ✅ Logout & login kembali (pastikan tidak ada 419!)

## 🐛 Troubleshooting

### Error 419 (CSRF Token Mismatch)

```
✅ Set SESSION_DRIVER=cookie
✅ Set SESSION_SECURE_COOKIE=true
✅ Set SESSION_DOMAIN=.your-domain.vercel.app (perhatikan titik di awal!)
✅ Clear browser cookies
```

### Error 404 pada /login atau /verify-email

```
✅ Pastikan vercel.json ter-commit
✅ Check Vercel deployment logs
✅ Pastikan routing di vercel.json benar
```

### Email tidak terkirim

```
✅ Gunakan SMTP credentials yang benar
✅ Untuk Gmail: gunakan App Password, bukan password biasa
✅ Test email locally dulu
```

### Payment gagal

```
✅ Pastikan menggunakan Midtrans PRODUCTION keys
✅ Update callback URL di Midtrans dashboard
✅ Check Midtrans logs
```

## 📞 Need Help?

1. Check logs: `vercel logs`
2. Review [VERCEL_DEPLOYMENT.md](VERCEL_DEPLOYMENT.md)
3. Use [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md)

---

## 🔄 Update Production

Setelah deployment awal, untuk update selanjutnya:

```bash
# Make changes
git add .
git commit -m "Your changes"
git push origin main

# Vercel akan auto-deploy!
```

---

**Happy Deploying! 🎉**
