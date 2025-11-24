# ✅ Pre-Deployment Checklist

Gunakan checklist ini sebelum deploy ke Vercel untuk memastikan tidak ada yang terlewat.

## 📋 Code & Configuration

-   [ ] All code committed to Git
-   [ ] `vercel.json` configured correctly
-   [ ] `.env.production.example` updated with latest variables
-   [ ] `.vercelignore` configured
-   [ ] `bootstrap/app.php` configured for serverless
-   [ ] `config/session.php` uses cookie driver for serverless
-   [ ] Trust proxies enabled in `bootstrap/app.php`

## 🗄️ Database

-   [ ] Production database created
-   [ ] Database credentials ready
-   [ ] Migrations tested locally first
-   [ ] Database accessible from internet (whitelist Vercel IPs if needed)
-   [ ] Backup plan in place

## 🔐 Environment Variables in Vercel

### Application

-   [ ] `APP_NAME=Pakebareng`
-   [ ] `APP_ENV=production`
-   [ ] `APP_KEY` generated (`php artisan key:generate --show`)
-   [ ] `APP_DEBUG=false` (IMPORTANT!)
-   [ ] `APP_URL` set to actual Vercel URL
-   [ ] `APP_IS_SERVERLESS=true`

### Database

-   [ ] `DB_CONNECTION` (mysql/pgsql)
-   [ ] `DB_HOST`
-   [ ] `DB_PORT`
-   [ ] `DB_DATABASE`
-   [ ] `DB_USERNAME`
-   [ ] `DB_PASSWORD`

### Session (Critical for 419 fix!)

-   [ ] `SESSION_DRIVER=cookie`
-   [ ] `SESSION_ENCRYPT=true`
-   [ ] `SESSION_SECURE_COOKIE=true`
-   [ ] `SESSION_SAME_SITE=none`
-   [ ] `SESSION_DOMAIN` (with dot prefix!)

### Email

-   [ ] `MAIL_MAILER`
-   [ ] `MAIL_HOST`
-   [ ] `MAIL_PORT`
-   [ ] `MAIL_USERNAME`
-   [ ] `MAIL_PASSWORD`
-   [ ] `MAIL_ENCRYPTION`
-   [ ] `MAIL_FROM_ADDRESS`
-   [ ] `MAIL_FROM_NAME`

### Midtrans

-   [ ] `MIDTRANS_SERVER_KEY` (production)
-   [ ] `MIDTRANS_CLIENT_KEY` (production)
-   [ ] `MIDTRANS_MERCHANT_ID`
-   [ ] `MIDTRANS_IS_PRODUCTION=true`

### Google OAuth (if using)

-   [ ] `GOOGLE_CLIENT_ID`
-   [ ] `GOOGLE_CLIENT_SECRET`
-   [ ] `GOOGLE_REDIRECT_URI`

### Cache & Queue

-   [ ] `CACHE_STORE=database`
-   [ ] `QUEUE_CONNECTION=database`

## 🏗️ Build & Assets

-   [ ] `npm install` completed
-   [ ] `npm run build` completed successfully
-   [ ] Build files in `public/build/` directory
-   [ ] No build errors in console
-   [ ] Assets loaded correctly locally

## 🔗 External Services

### Midtrans

-   [ ] Production account activated
-   [ ] Callback URL updated: `https://your-domain.vercel.app/midtrans/notify`
-   [ ] Test transaction works in sandbox
-   [ ] Switched to production keys

### Google OAuth

-   [ ] OAuth consent screen configured
-   [ ] Authorized redirect URI added: `https://your-domain.vercel.app/auth/google/callback`
-   [ ] OAuth app verified (if required)

### Email Provider

-   [ ] SMTP credentials correct
-   [ ] From address verified
-   [ ] Test email sent successfully
-   [ ] Not in spam folder

## 📦 Deployment

-   [ ] Vercel project created/connected
-   [ ] Git repository linked to Vercel
-   [ ] Build command configured (if custom)
-   [ ] Output directory set to `public` (if needed)
-   [ ] Environment variables set in Vercel Dashboard

## 🗃️ Database Migration

Choose one method:

### Option A: Remote Migration (Recommended)

```bash
# Update .env to point to production database temporarily
php artisan migrate --force
# Restore .env to local
```

### Option B: Database Tool

-   [ ] Import SQL dump using phpMyAdmin/TablePlus/etc
-   [ ] Or run migrations via database management tool

## 🚀 Deploy

-   [ ] Run: `bash deploy-prepare.sh` (if created)
-   [ ] Commit and push to Git:
    ```bash
    git add .
    git commit -m "Configure for production deployment"
    git push origin main
    ```
-   [ ] Or deploy via CLI: `vercel --prod`
-   [ ] Wait for deployment to complete
-   [ ] Check deployment logs for errors

## ✅ Post-Deployment Verification

### Automated Test

-   [ ] Run: `bash deploy-verify.sh https://your-domain.vercel.app`

### Manual Test

-   [ ] Visit homepage - loads correctly
-   [ ] Visit `/login` - returns 200, no 404
-   [ ] Visit `/register` - returns 200, no 404
-   [ ] Register new test account
-   [ ] Email verification sent
-   [ ] Email received and link works
-   [ ] Login with verified account
-   [ ] Browse products
-   [ ] Add product to cart/booking
-   [ ] Test payment flow (with small amount)
-   [ ] Payment callback received
-   [ ] Subscription activated
-   [ ] Dashboard accessible
-   [ ] Logout works
-   [ ] Login again works (no 419 error!)

### Security Check

-   [ ] `APP_DEBUG` is false (check by triggering error)
-   [ ] HTTPS enforced (no HTTP access)
-   [ ] Session persists across requests
-   [ ] CSRF token working (no 419 on forms)
-   [ ] No sensitive data in error messages

## 🔍 Monitoring

-   [ ] Vercel Analytics enabled (optional)
-   [ ] Error tracking configured (Sentry, etc) (optional)
-   [ ] Database monitoring setup
-   [ ] Email delivery monitoring

## 📝 Documentation

-   [ ] Update README with production URL
-   [ ] Document any production-specific configuration
-   [ ] Save backup of environment variables securely
-   [ ] Update team with deployment status

## 🆘 Rollback Plan

-   [ ] Know how to revert to previous deployment in Vercel
-   [ ] Database backup before migration
-   [ ] Documented steps to restore if needed

---

## 🎉 Deployment Success!

When all checks pass:

1. ✅ Announce to team
2. 📢 Update status page (if any)
3. 🎊 Celebrate! 🚀

---

## 🐛 If Something Goes Wrong

### Quick Fixes

**419 Error on Login/Register:**

-   Check `SESSION_DRIVER=cookie` in Vercel env
-   Check `SESSION_DOMAIN` has dot prefix
-   Check `SESSION_SECURE_COOKIE=true`
-   Clear browser cookies and try again

**404 on Routes:**

-   Check `vercel.json` is committed
-   Check Vercel deployment logs
-   Verify routing order in `vercel.json`

**Email Not Sending:**

-   Test credentials locally first
-   Check SMTP logs
-   Verify firewall allows outbound SMTP
-   Check spam folder

**Payment Fails:**

-   Verify using production keys
-   Check Midtrans callback URL
-   Check Midtrans dashboard logs
-   Verify webhook endpoint accessible

### Get Help

-   Check Vercel deployment logs: `vercel logs`
-   Check Laravel logs in Vercel dashboard
-   Review `VERCEL_DEPLOYMENT.md` for troubleshooting
-   Contact support if needed

---

**Checklist Last Updated:** November 25, 2025
