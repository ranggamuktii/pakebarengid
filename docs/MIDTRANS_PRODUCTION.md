# Midtrans Production Setup Guide

## Overview

Aplikasi Pakebareng telah dikonfigurasi untuk menggunakan **Midtrans** sebagai payment gateway production-ready dengan fitur QRIS payment.

## Perubahan dari Mayar ke Midtrans

-   ✅ Semua referensi Mayar telah diganti dengan Midtrans
-   ✅ Routes telah diupdate ke `/midtrans/*`
-   ✅ Konfigurasi production-ready dengan 3DS dan sanitization enabled
-   ✅ Support untuk QRIS payment dengan multiple acquirers

## Konfigurasi Environment Variables

### Production Environment (.env)

```env
# Midtrans Payment Gateway - Production
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_MERCHANT_ID=your_production_merchant_id
MIDTRANS_SERVER_KEY=your_production_server_key
MIDTRANS_CLIENT_KEY=your_production_client_key
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
MIDTRANS_QRIS_ACQUIRER=gopay
```

### Development/Sandbox Environment

```env
# Midtrans Payment Gateway - Sandbox
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_MERCHANT_ID=your_sandbox_merchant_id
MIDTRANS_SERVER_KEY=your_sandbox_server_key
MIDTRANS_CLIENT_KEY=your_sandbox_client_key
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
MIDTRANS_QRIS_ACQUIRER=gopay
```

## Cara Mendapatkan Credentials Midtrans

### 1. Register di Midtrans

-   Kunjungi [https://dashboard.midtrans.com/register](https://dashboard.midtrans.com/register)
-   Daftar sebagai merchant
-   Verifikasi email dan lengkapi data bisnis

### 2. Mendapatkan Credentials

#### Sandbox (Testing)

1. Login ke [Midtrans Dashboard](https://dashboard.midtrans.com)
2. Pilih environment **Sandbox**
3. Pergi ke **Settings** → **Access Keys**
4. Copy:
    - **Server Key** → `MIDTRANS_SERVER_KEY`
    - **Client Key** → `MIDTRANS_CLIENT_KEY`
    - **Merchant ID** → `MIDTRANS_MERCHANT_ID`

#### Production

1. Pastikan account Midtrans sudah diapprove untuk production
2. Switch ke environment **Production**
3. Pergi ke **Settings** → **Access Keys**
4. Copy production credentials
5. Update file `.env` dengan credentials production

## Setup Webhook Midtrans

### 1. Konfigurasi Notification URL

1. Login ke [Midtrans Dashboard](https://dashboard.midtrans.com)
2. Pilih environment yang sesuai (Sandbox/Production)
3. Pergi ke **Settings** → **Configuration** → **Notification URL**
4. Set Payment Notification URL:
    ```
    https://your-domain.com/midtrans/notify
    ```
5. Set Finish Redirect URL:
    ```
    https://your-domain.com/midtrans/finish
    ```

### 2. Whitelist IP (Production)

Untuk production, pastikan server Anda menerima request dari IP Midtrans:

-   103.208.23.0/24
-   103.208.23.6/32
-   103.127.16.0/23
-   103.127.17.6/32

## Testing

### Sandbox Testing

Gunakan test credentials dari Midtrans untuk testing di sandbox environment:

-   GoPay QRIS: Gunakan aplikasi GoPay simulator
-   QRIS lainnya: Gunakan QR scanner testing

### Production Testing

1. Pastikan semua credentials production sudah benar
2. Test dengan transaksi kecil terlebih dahulu
3. Verifikasi webhook notification diterima dengan benar
4. Cek log di `storage/logs/laravel.log`

## Endpoints

### Public Endpoints

-   **POST** `/midtrans/notify` - Webhook notification dari Midtrans (CSRF disabled)
-   **GET** `/midtrans/finish` - Redirect page setelah payment

### Authenticated Endpoints

-   **GET** `/midtrans/status/{productSubscription}` - Check payment status

## Features

### 1. QRIS Payment

-   Support multiple acquirers (GoPay, DANA, ShopeePay, dll)
-   QR code generation otomatis
-   Expiry time 15 menit (configurable)

### 2. Payment Status Tracking

-   Real-time status update via webhook
-   Long polling untuk UI updates
-   Status mapping: settlement, pending, expire, cancel

### 3. Security Features

-   ✅ Signature verification untuk webhook
-   ✅ 3D Secure enabled
-   ✅ Input sanitization
-   ✅ HTTPS required untuk production

### 4. Background Processing

-   Webhook processing menggunakan queue jobs
-   Retry mechanism untuk failed notifications
-   Comprehensive logging

## Troubleshooting

### Webhook tidak diterima

1. Cek firewall/security group membuka port untuk Midtrans IP
2. Verifikasi Notification URL di dashboard Midtrans
3. Cek logs: `tail -f storage/logs/laravel.log`
4. Pastikan CSRF protection disabled untuk `/midtrans/notify`

### Payment status tidak update

1. Cek queue worker berjalan: `php artisan queue:work`
2. Verifikasi signature key benar
3. Cek table `mayar_webhook_logs` untuk error details

### QRIS tidak muncul

1. Verifikasi `MIDTRANS_QRIS_ACQUIRER` setting
2. Cek response dari Midtrans di `gateway_raw` column
3. Pastikan gross_amount valid (min Rp 1.000)

## Monitoring

### Log Locations

-   **Laravel logs**: `storage/logs/laravel.log`
-   **Webhook logs**: Database table `mayar_webhook_logs`
-   **Queue logs**: Monitor via `php artisan queue:work -v`

### Key Metrics

-   Payment success rate
-   Webhook delivery rate
-   Average payment completion time
-   QRIS scan rate

## Migration from Sandbox to Production

### Checklist

-   [ ] Dapatkan production credentials dari Midtrans
-   [ ] Update `.env` dengan production keys
-   [ ] Set `MIDTRANS_IS_PRODUCTION=true`
-   [ ] Konfigurasi notification URL di Midtrans dashboard (production)
-   [ ] Whitelist Midtrans IPs di firewall
-   [ ] Test dengan transaksi kecil
-   [ ] Monitor logs untuk 24 jam pertama
-   [ ] Setup monitoring alerts

### Important Notes

⚠️ **NEVER commit `.env` file ke Git**
⚠️ **NEVER expose Server Key di client-side code**
⚠️ **ALWAYS use HTTPS in production**
⚠️ **ALWAYS verify webhook signatures**

## Support

-   Midtrans Documentation: [https://docs.midtrans.com](https://docs.midtrans.com)
-   Midtrans Support: support@midtrans.com
-   Developer Slack: Join di Midtrans Dashboard

## Version History

-   **v2.0** - Migration dari Mayar ke Midtrans (December 2025)
-   **v1.5** - Improved webhook handling dengan queue jobs
-   **v1.0** - Initial Midtrans integration dengan QRIS support
