# Mayar Payment Gateway Integration

## Overview

Integrasi payment gateway Mayar dengan **2 pilihan metode**:

### 🎯 **Dynamic QR Code (Current Implementation)**

-   ✅ QR code langsung tampil di halaman (PNG image)
-   ✅ Customer data tersimpan di database kita
-   ✅ Expired 15 menit
-   ⚠️ **Tidak ada webhook** - perlu manual check status
-   ⚠️ **Tidak tercatat di Mayar** sampai dibayar

### 📄 **Invoice API (Alternative)**

-   ✅ Customer data terkirim ke Mayar
-   ✅ Webhook notification otomatis
-   ✅ Transaction tracking lengkap
-   ✅ Expired 24 jam
-   ⚠️ **Redirect ke halaman Mayar** - tidak tampil QR langsung

**Pilihan saat ini:** Dynamic QR untuk UX lebih baik (QR langsung tampil tanpa redirect)

## Konfigurasi

Tambahkan ke `.env`:

```env
MAYAR_API_KEY=your_api_key_here
MAYAR_SECRET_KEY=your_secret_key_here
```

## Fitur

### 1. Generate QR Code untuk Pembayaran (Dynamic QR)

```php
use App\Services\MayarService;

$mayar = app(MayarService::class);
$result = $mayar->createQrisCharge($subscription);

// Returns:
// [
//   'qr_url' => 'https://media.mayar.id/images/resized/480/xxx.png',
//   'payment_id' => 'PB-xxx',
//   'expires_at' => Carbon instance (15 menit dari sekarang)
// ]

// Customer data tersimpan di $subscription (database kita):
// - $subscription->name
// - $subscription->email
// - $subscription->phone
```

### 2. Generate Invoice untuk Pembayaran (Alternative)

```php
// Jika ingin webhook & tracking lengkap, gunakan Invoice API
$result = $mayar->createInvoice($subscription);

// Returns:
// [
//   'invoice_id' => 'uuid',
//   'transaction_id' => 'uuid',
//   'payment_link' => 'https://pake-bareng.myr.id/invoices/xxx',
//   'expires_at' => Carbon instance (24 jam)
// ]

// Customer redirect ke payment_link (halaman Mayar)
```

### 3. Cek Status Transaksi

```bash
# Cek saldo Mayar
php artisan mayar:sync --balance

# Cek transaksi unpaid
php artisan mayar:sync --unpaid

# Cek transaksi paid
php artisan mayar:sync --paid

# Full sync (update database dengan status terbaru)
php artisan mayar:sync
```

### 3. Manual Sync untuk Update Status

```php
$mayar = app(MayarService::class);

// Sinkronisasi semua transaksi
$stats = $mayar->syncUnpaidTransactions();
// Returns: ['synced' => 10, 'paid' => 3, 'errors' => 0]

// Get balance
$balance = $mayar->getBalance();
// Returns: ['totalBalance' => 0, 'availableBalance' => 0, 'pendingBalance' => 0]
```

## API Endpoints yang Digunakan

| Endpoint                     | Method | Fungsi                   |
| ---------------------------- | ------ | ------------------------ |
| `/hl/v1/qrcode/create`       | POST   | Generate Dynamic QR Code |
| `/hl/v1/transactions/unpaid` | GET    | List transaksi unpaid    |
| `/hl/v1/transactions/paid`   | GET    | List transaksi paid      |
| `/hl/v1/balance`             | GET    | Cek saldo akun           |

## Limitasi Dynamic QR Code

### ⚠️ **PENTING: Dynamic QR Code Limitations**

1. **Tidak ada webhook/callback** - Mayar Dynamic QR tidak mengirim notifikasi otomatis saat pembayaran selesai
2. **Tidak ada transaction tracking** - QR code tidak tercatat di daftar transaksi sampai dibayar
3. **Manual status checking required** - Harus polling `/transactions/paid` untuk cek pembayaran baru

### Solusi untuk Manual Checking

#### Option 1: Scheduled Command (Recommended)

Tambahkan ke `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Sync Mayar transactions setiap 5 menit
    $schedule->command('mayar:sync')
             ->everyFiveMinutes()
             ->withoutOverlapping();
}
```

#### Option 2: Frontend Polling

User klik tombol "Cek Status Pembayaran" yang memanggil endpoint:

```javascript
// resources/views/booking/booking.blade.php
setInterval(async () => {
    const response = await fetch(`/mayar/check-status/${bookingId}`);
    const data = await response.json();
    if (data.is_paid) {
        window.location.href = "/booking/success";
    }
}, 10000); // Cek setiap 10 detik
```

Backend endpoint:

```php
// routes/web.php
Route::get('/mayar/check-status/{subscription}', function(ProductSubscription $subscription) {
    $mayar = app(MayarService::class);

    // Cek di API Mayar
    $paidTxs = $mayar->getPaidTransactions(1, 20);
    foreach ($paidTxs as $tx) {
        if (($tx['amount'] ?? 0) == $subscription->total_amount) {
            $subscription->update([
                'is_paid' => true,
                'gateway_status' => 'paid',
                'gateway_transaction_id' => $tx['id'],
                'gateway_raw' => $tx,
            ]);
            break;
        }
    }

    return response()->json([
        'is_paid' => $subscription->is_paid,
        'status' => $subscription->gateway_status,
    ]);
});
```

## Rate Limiting

⚠️ **Mayar API Rate Limit: 20 requests per minute**

Jika terkena rate limit (HTTP 429), tunggu 60 detik sebelum retry.

## Testing

### Test via Terminal

```bash
# Test generate QR
php test_mayar.php

# Test sync
php artisan mayar:sync --balance
php artisan mayar:sync --unpaid
php artisan mayar:sync --paid
```

### Test via Web

1. Buat booking baru dari `/booking`
2. QR code akan tampil otomatis
3. Scan QR dengan e-wallet untuk test payment
4. Setelah bayar, jalankan `php artisan mayar:sync` untuk update status

## Troubleshooting

### QR Code tidak muncul

-   Cek `.env` MAYAR_API_KEY sudah benar
-   Cek logs di `storage/logs/laravel.log`
-   Pastikan tidak terkena rate limit (429)

### Status tidak update setelah bayar

-   Jalankan manual: `php artisan mayar:sync`
-   Cek response di `/transactions/paid`
-   Matching dilakukan by `amount` dan `timestamp`

### Database error "duration cannot be null"

-   Field `duration` di `product_subscriptions` harus integer
-   Code sudah handle string "1 day" → convert ke integer `1`

## Migration dari Midtrans

Perubahan yang dilakukan:

1. ✅ Routes: `midtrans.*` → `mayar.*`
2. ✅ Service: `MidtransService` → `MayarService`
3. ✅ Endpoint: Snap Token → Dynamic QR Code
4. ✅ Response: `payment_url` → `qr_url` (PNG image)
5. ✅ Webhook: Midtrans callback → Manual polling (limitation)

## Contact

Dokumentasi API: https://docs.mayar.id/
Support: pakebareng.id@gmail.com
