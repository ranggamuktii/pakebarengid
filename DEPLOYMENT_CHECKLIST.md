# 🚀 Midtrans Production Deployment Checklist

## Pre-Deployment

### 1. Midtrans Account Setup

-   [ ] Account Midtrans sudah verified untuk production
-   [ ] Production credentials sudah didapatkan:
    -   [ ] Production Server Key
    -   [ ] Production Client Key
    -   [ ] Merchant ID

### 2. Environment Configuration

-   [ ] File `.env` sudah dikonfigurasi dengan production values:
    ```env
    MIDTRANS_IS_PRODUCTION=true
    MIDTRANS_MERCHANT_ID=your_production_merchant_id
    MIDTRANS_SERVER_KEY=your_production_server_key
    MIDTRANS_CLIENT_KEY=your_production_client_key
    MIDTRANS_IS_SANITIZED=true
    MIDTRANS_IS_3DS=true
    MIDTRANS_QRIS_ACQUIRER=gopay
    ```
-   [ ] File `.env` TIDAK ada di Git repository (cek `.gitignore`)
-   [ ] Application running di HTTPS (SSL certificate installed)

### 3. Midtrans Dashboard Configuration

-   [ ] Switch ke environment **Production** di dashboard
-   [ ] Payment Notification URL dikonfigurasi:
    ```
    https://your-domain.com/midtrans/notify
    ```
-   [ ] Finish Redirect URL dikonfigurasi:
    ```
    https://your-domain.com/midtrans/finish
    ```
-   [ ] Payment methods enabled (QRIS, dll)

### 4. Server Configuration

-   [ ] Queue worker running:
    ```bash
    php artisan queue:work --queue=midtrans,default --daemon
    ```
-   [ ] Supervisor configured untuk queue worker (auto restart)
-   [ ] Firewall membuka akses untuk Midtrans IPs:
    -   103.208.23.0/24
    -   103.208.23.6/32
    -   103.127.16.0/23
    -   103.127.17.6/32

### 5. Database

-   [ ] Migration sudah running:
    ```bash
    php artisan migrate --force
    ```
-   [ ] Table `mayar_webhook_logs` exists untuk logging

## Deployment Steps

### 1. Code Deployment

```bash
# Pull latest code
git checkout rename/mayar-to-midtrans
git pull origin rename/mayar-to-midtrans

# Install dependencies
composer install --no-dev --optimize-autoloader

# Clear and cache config
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Environment Setup

```bash
# Copy production environment
cp .env.production .env

# Generate application key (if fresh install)
php artisan key:generate

# Update dengan actual production credentials
nano .env
```

### 3. Database Migration

```bash
php artisan migrate --force
```

### 4. Queue Worker Setup

```bash
# Setup supervisor
sudo nano /etc/supervisor/conf.d/pakebareng-worker.conf
```

**Supervisor configuration:**

```ini
[program:pakebareng-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3 --max-time=3600 --queue=midtrans,default
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
# Reload supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start pakebareng-worker:*
```

### 5. File Permissions

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Post-Deployment Testing

### 1. Basic Health Check

-   [ ] Website accessible via HTTPS
-   [ ] No errors in browser console
-   [ ] Login functionality works

### 2. Payment Flow Testing

-   [ ] Create test booking dengan amount kecil (Rp 10.000)
-   [ ] QRIS code muncul dengan benar
-   [ ] Scan QR code dengan test payment
-   [ ] Payment notification diterima
-   [ ] Payment status updated di database
-   [ ] User redirect ke success page
-   [ ] Email notification sent (if configured)

### 3. Webhook Testing

-   [ ] Check webhook logs:
    ```bash
    tail -f storage/logs/laravel.log | grep -i midtrans
    ```
-   [ ] Verify webhook signature validation working
-   [ ] Check queue jobs processed:
    ```bash
    php artisan queue:work -v
    ```

### 4. Database Verification

```sql
-- Check recent transactions
SELECT * FROM product_subscriptions
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
ORDER BY created_at DESC;

-- Check webhook logs
SELECT * FROM mayar_webhook_logs
ORDER BY created_at DESC
LIMIT 10;
```

## Monitoring Setup

### 1. Log Monitoring

```bash
# Real-time log monitoring
tail -f storage/logs/laravel.log

# Search for errors
grep -i "error\|exception" storage/logs/laravel.log

# Monitor webhook events
grep -i "midtrans" storage/logs/laravel.log
```

### 2. Application Monitoring

-   [ ] Setup monitoring tools (New Relic, Sentry, dll)
-   [ ] Configure error alerts
-   [ ] Setup uptime monitoring
-   [ ] Configure payment success rate alerts

### 3. Queue Monitoring

```bash
# Check queue status
php artisan queue:work --once -v

# Monitor failed jobs
SELECT * FROM failed_jobs ORDER BY failed_at DESC;
```

## Rollback Plan

### If Issues Occur:

```bash
# 1. Rollback code
git checkout main
composer install --no-dev --optimize-autoloader

# 2. Clear cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 3. Restart services
sudo supervisorctl restart pakebareng-worker:*
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

## Common Issues & Solutions

### Issue: Webhook tidak diterima

**Solution:**

1. Cek firewall rules
2. Verify notification URL di Midtrans dashboard
3. Test webhook manually via Midtrans dashboard
4. Check nginx/apache logs for request errors

### Issue: Payment status tidak update

**Solution:**

1. Check queue worker running: `sudo supervisorctl status`
2. Check failed jobs: `SELECT * FROM failed_jobs;`
3. Verify signature verification working
4. Check Midtrans server key valid

### Issue: QRIS tidak generate

**Solution:**

1. Check Midtrans credentials valid
2. Verify amount >= Rp 1.000
3. Check `gateway_raw` response in database
4. Enable debug logging untuk detailed error

## Performance Optimization

-   [ ] Enable OPcache for PHP
-   [ ] Setup Redis for cache & sessions
-   [ ] Configure database indexing
-   [ ] Setup CDN for static assets
-   [ ] Enable gzip compression

## Security Checklist

-   [ ] SSL/TLS certificate valid dan up-to-date
-   [ ] `.env` file tidak accessible via web
-   [ ] Database credentials secure
-   [ ] Midtrans server key tidak exposed
-   [ ] CSRF protection enabled (kecuali `/midtrans/notify`)
-   [ ] Input validation & sanitization enabled
-   [ ] Rate limiting configured untuk webhooks
-   [ ] Security headers configured (HSTS, CSP, dll)

## Maintenance

### Daily

-   Monitor error logs
-   Check payment success rate
-   Verify webhook delivery

### Weekly

-   Review failed transactions
-   Check disk space
-   Update dependencies (security patches)

### Monthly

-   Review Midtrans transaction reports
-   Audit security logs
-   Performance optimization review
-   Backup database

## Emergency Contacts

-   **Midtrans Support:** support@midtrans.com
-   **Midtrans Phone:** +62 21 2212 9959
-   **Emergency Slack:** [Midtrans Developer Slack]

## Documentation References

-   [Midtrans Production Guide](./MIDTRANS_PRODUCTION.md)
-   [Midtrans Official Docs](https://docs.midtrans.com)
-   [Laravel Queue Documentation](https://laravel.com/docs/queues)

---

**Last Updated:** December 22, 2025
**Deployment Version:** v2.0 - Midtrans Production Ready
