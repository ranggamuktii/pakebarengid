# 🔐 Vercel Environment Variables - Quick Reference

Buka: **Vercel Dashboard** → **Your Project** → **Settings** → **Environment Variables**

## ✅ Required Variables (WAJIB)

| Variable            | Value                            | Description                                 |
| ------------------- | -------------------------------- | ------------------------------------------- |
| `APP_NAME`          | `Pakebareng`                     | Application name                            |
| `APP_ENV`           | `production`                     | Environment                                 |
| `APP_KEY`           | `base64:...`                     | Generate: `php artisan key:generate --show` |
| `APP_DEBUG`         | `false`                          | MUST be false in production                 |
| `APP_URL`           | `https://your-domain.vercel.app` | Your actual Vercel URL                      |
| `APP_IS_SERVERLESS` | `true`                           | Enable serverless mode                      |

## 🗄️ Database (WAJIB)

| Variable        | Example           | Description       |
| --------------- | ----------------- | ----------------- |
| `DB_CONNECTION` | `mysql`           | Database type     |
| `DB_HOST`       | `db.example.com`  | Database host     |
| `DB_PORT`       | `3306`            | Database port     |
| `DB_DATABASE`   | `pakebareng_prod` | Database name     |
| `DB_USERNAME`   | `admin`           | Database user     |
| `DB_PASSWORD`   | `your-password`   | Database password |

**Recommended Providers:**

-   ✅ PlanetScale (MySQL serverless)
-   ✅ Railway
-   ✅ AWS RDS
-   ✅ DigitalOcean Managed Database

## 🍪 Session (WAJIB untuk fix 419 error)

| Variable                | Value                     | Description                  |
| ----------------------- | ------------------------- | ---------------------------- |
| `SESSION_DRIVER`        | `cookie`                  | Use cookie for serverless    |
| `SESSION_ENCRYPT`       | `true`                    | Encrypt session data         |
| `SESSION_SECURE_COOKIE` | `true`                    | HTTPS only                   |
| `SESSION_SAME_SITE`     | `none`                    | Allow cross-site (if needed) |
| `SESSION_DOMAIN`        | `.your-domain.vercel.app` | Note the dot prefix!         |
| `SESSION_LIFETIME`      | `120`                     | Minutes                      |

## 📧 Email (WAJIB untuk verification)

| Variable            | Example                 | Description     |
| ------------------- | ----------------------- | --------------- |
| `MAIL_MAILER`       | `smtp`                  | Mail driver     |
| `MAIL_HOST`         | `smtp.gmail.com`        | SMTP host       |
| `MAIL_PORT`         | `587`                   | SMTP port       |
| `MAIL_USERNAME`     | `your@gmail.com`        | Email address   |
| `MAIL_PASSWORD`     | `your-app-password`     | App password    |
| `MAIL_ENCRYPTION`   | `tls`                   | Encryption type |
| `MAIL_FROM_ADDRESS` | `noreply@pakebareng.id` | From email      |
| `MAIL_FROM_NAME`    | `Pakebareng`            | From name       |

**Gmail Setup:**

1. Enable 2FA on your Google account
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Use app password (not your actual password)

**Alternatives:**

-   SendGrid (recommended)
-   Mailgun
-   Amazon SES
-   Postmark

## 💳 Midtrans (WAJIB untuk payment)

| Variable                 | Value            | Description           |
| ------------------------ | ---------------- | --------------------- |
| `MIDTRANS_SERVER_KEY`    | `Mid-server-...` | Production server key |
| `MIDTRANS_CLIENT_KEY`    | `Mid-client-...` | Production client key |
| `MIDTRANS_MERCHANT_ID`   | `G...`           | Your merchant ID      |
| `MIDTRANS_IS_PRODUCTION` | `true`           | Production mode       |
| `MIDTRANS_QRIS_ACQUIRER` | `gopay`          | QRIS acquirer         |

**Important:** Update callback URL in Midtrans Dashboard:

```
https://your-domain.vercel.app/midtrans/notify
```

## 🔐 Google OAuth (Jika menggunakan)

| Variable               | Example                           | Description     |
| ---------------------- | --------------------------------- | --------------- |
| `GOOGLE_CLIENT_ID`     | `xxx.apps.googleusercontent.com`  | OAuth client ID |
| `GOOGLE_CLIENT_SECRET` | `GOCSPX-...`                      | OAuth secret    |
| `GOOGLE_REDIRECT_URI`  | `${APP_URL}/auth/google/callback` | Callback URL    |

**Setup:**

1. Google Cloud Console: https://console.cloud.google.com
2. Enable Google+ API
3. Create OAuth 2.0 credentials
4. Add authorized redirect URI

## 📦 Cache & Queue

| Variable           | Value      | Description            |
| ------------------ | ---------- | ---------------------- |
| `CACHE_STORE`      | `database` | Use database for cache |
| `QUEUE_CONNECTION` | `database` | Use database for queue |

## 🌍 Locale

| Variable              | Value | Description |
| --------------------- | ----- | ----------- |
| `APP_LOCALE`          | `id`  | Indonesian  |
| `APP_FALLBACK_LOCALE` | `id`  | Fallback    |

## 🔒 Security (Optional but Recommended)

| Variable        | Value | Description             |
| --------------- | ----- | ----------------------- |
| `BCRYPT_ROUNDS` | `12`  | Password hashing rounds |

## 📊 Logging

| Variable      | Value   | Description            |
| ------------- | ------- | ---------------------- |
| `LOG_CHANNEL` | `stack` | Log channel            |
| `LOG_LEVEL`   | `error` | Production: error only |

---

## 🚀 How to Set in Vercel

### Method 1: Vercel Dashboard (Recommended)

1. Go to https://vercel.com/dashboard
2. Select your project
3. Go to **Settings** → **Environment Variables**
4. Add each variable one by one
5. Select **Production** environment
6. Click **Save**

### Method 2: Vercel CLI

```bash
vercel env add APP_NAME production
# Input: Pakebareng

vercel env add APP_KEY production
# Input: base64:...
```

### Method 3: Bulk Import

Create `vercel-env.txt`:

```
APP_NAME=Pakebareng
APP_ENV=production
...
```

Then:

```bash
cat vercel-env.txt | while read line; do
  key=$(echo $line | cut -d'=' -f1)
  value=$(echo $line | cut -d'=' -f2-)
  vercel env add $key production <<< "$value"
done
```

---

## ✅ Verification Checklist

After setting all variables:

-   [ ] `APP_KEY` is set (32 chars base64)
-   [ ] `APP_DEBUG` is `false`
-   [ ] `APP_URL` matches your Vercel domain
-   [ ] Database credentials are correct
-   [ ] `SESSION_DRIVER` is `cookie`
-   [ ] `SESSION_DOMAIN` has dot prefix
-   [ ] `SESSION_SECURE_COOKIE` is `true`
-   [ ] Email credentials work (send test email)
-   [ ] Midtrans keys are PRODUCTION keys
-   [ ] Midtrans callback URL is updated
-   [ ] Google OAuth redirect URI is whitelisted

---

## 🧪 Test Your Setup

After deployment, test:

```bash
# Homepage
curl https://your-domain.vercel.app

# Login page (should return 200)
curl https://your-domain.vercel.app/login

# API endpoint
curl https://your-domain.vercel.app/api/products
```

Or use the verification script:

```bash
bash deploy-verify.sh https://your-domain.vercel.app
```

---

**Last Updated:** November 25, 2025
