# Setup Mayar Payment Gateway

## 1. Pendaftaran Mayar

1. Daftar akun di [https://mayar.id](https://mayar.id)
2. Verifikasi email dan lengkapi data bisnis
3. Login ke dashboard Mayar
4. Pergi ke menu **Settings** > **API Keys** atau **Developer**
5. Di sana Anda akan menemukan:
    - **API Key** (untuk autentikasi request ke Mayar)
    - **Secret Key** (untuk verifikasi webhook signature)
6. Untuk sandbox/testing, biasanya ada toggle untuk switch ke mode sandbox yang akan memberikan API keys terpisah

**Catatan penting:**

-   **API Key** digunakan di header `Authorization: Bearer {API_KEY}` saat membuat payment
-   **Secret Key** digunakan untuk verifikasi HMAC signature dari webhook Mayar agar tidak bisa di-fake
-   Jangan share API Key & Secret Key ke publik atau commit ke git

## 2. Konfigurasi Environment

Tambahkan kredensial Mayar ke file `.env`:

```env
MAYAR_API_KEY=your_api_key_here
MAYAR_SECRET_KEY=your_secret_key_here
MAYAR_IS_PRODUCTION=true
```

**Penting:**

-   Pastikan `MAYAR_IS_PRODUCTION=true` karena Mayar hanya memiliki environment production.
-   Gunakan API Key yang valid dari dashboard Mayar.

## 3. Webhook URL

Setelah deploy, konfigurasikan webhook URL di dashboard Mayar:

```
https://yourdomain.com/mayar/notify
```

**Catatan:** Mayar akan mengirimkan signature di header `X-Mayar-Signature` untuk verifikasi keamanan.

## 4. Struktur Response Mayar

### Create Payment Response

```json
{
    "id": "pay_xxx",
    "status": "pending",
    "qr_code": "https://api.mayar.id/qr/xxx",
    "qr_string": "00020101...",
    "amount": 50000,
    "reference_id": "PB-20250110-001",
    "expires_at": "2025-01-10T10:15:00Z",
    "created_at": "2025-01-10T10:00:00Z"
}
```

### Webhook Callback

```json
{
    "id": "pay_xxx",
    "status": "paid",
    "amount": 50000,
    "reference_id": "PB-20250110-001",
    "payment_method": "gopay",
    "paid_at": "2025-01-10T10:05:30Z"
}
```

## 5. Status Pembayaran

Mayar menggunakan status berikut:

-   `pending` - Menunggu pembayaran
-   `paid` - Pembayaran berhasil
-   `expired` - QR code expired
-   `cancelled` - Dibatalkan

## 6. Testing

Untuk testing di sandbox:

1. Gunakan `MAYAR_IS_PRODUCTION=false`
2. Mayar sandbox biasanya menyediakan test payment method
3. Cek dokumentasi Mayar untuk test credentials

## 7. Migration dari Midtrans

Perubahan utama:

1. **Endpoint berubah:**

    - `/midtrans/notify` → `/mayar/notify`
    - `/midtrans/finish` → `/mayar/finish`
    - `/midtrans/status/{id}` → `/mayar/status/{id}`

2. **Status field:**

    - Midtrans: `transaction_status` (settlement, capture, pending, expire, dll)
    - Mayar: `status` (paid, pending, expired, cancelled)

3. **Payment ID:**

    - Midtrans: `order_id` dan `transaction_id`
    - Mayar: `id` dan `reference_id`

4. **Schema database tetap sama** - hanya field `payment_gateway` berubah dari `midtrans-core` ke `mayar`

## 8. Keuntungan Mayar

-   ✅ Tidak ada batasan untuk aplikasi premium
-   ✅ API yang lebih sederhana
-   ✅ Support QRIS dengan berbagai e-wallet
-   ✅ Dashboard yang user-friendly
-   ✅ Settlement yang cepat

## 9. Troubleshooting

### QR Code tidak muncul

Cek:

1. API Key dan Secret Key sudah benar
2. `MAYAR_IS_PRODUCTION` sesuai dengan environment
3. Log error di `storage/logs/laravel.log`

### Webhook tidak diterima

Cek:

1. Webhook URL sudah dikonfigurasi di dashboard Mayar
2. Server bisa diakses dari internet (tidak localhost)
3. Route `/mayar/notify` sudah exclude dari CSRF protection

### Signature tidak valid

Cek:

1. Secret Key yang digunakan sama dengan di dashboard
2. Payload tidak dimodifikasi sebelum verifikasi
3. Header `X-Mayar-Signature` ada di request

## 10. Support

-   Dokumentasi: [https://docs.mayar.id](https://docs.mayar.id)
-   Support: support@mayar.id
-   Status Page: [https://status.mayar.id](https://status.mayar.id)
