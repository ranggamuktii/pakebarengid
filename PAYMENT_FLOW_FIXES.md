# Perbaikan Alur Pembayaran & Status Langganan

**Tanggal**: 2025-12-04  
**Framework**: Laravel 11.x  
**Severity**: CRITICAL & HIGH

---

## 🐛 Bug yang Diperbaiki

### CRITICAL FIX: Routing Flow dari "Pesanan Saya"

**Masalah**:

-   User yang klik pesanan dari "Langganan Saya" di-redirect ke halaman `booking_finished.blade.php`
-   Halaman ini tidak sesuai untuk pengecekan manual - hanya untuk flow setelah pembayaran baru
-   User dengan status unpaid tidak seharusnya melewati halaman "Pembayaran Berhasil"

**Solusi**:

1. **checkBookingDetails()** sekarang langsung return view `check_booking_details` dengan data lengkap
2. **booking_finished.blade.php** sekarang conditional:
    - Jika paid: Tampil "Pembayaran Berhasil 🎉" + auto-redirect
    - Jika unpaid: Tampil "Detail Pesanan" + no auto-redirect
3. Flash message sukses hanya muncul di `checkBookingDetails` setelah payment verification sukses

**Flow yang Benar**:

```
User di "Langganan Saya"
  → Submit form (POST /check-booking/details)
  → checkBookingDetails() melakukan payment verification
  → Return view check_booking_details langsung
  → User melihat detail lengkap dengan status terkini
```

**Flow Lama (SALAH)**:

```
User di "Langganan Saya"
  → checkBookingDetails()
  → Redirect ke booking_finished
  → User bingung kenapa lewat halaman "Pembayaran Berhasil"
```

---

### BUG-001: Status Pembayaran 'Stuck' (CRITICAL)

**Masalah**:

-   Status pembayaran tidak berubah setelah pembayaran susulan sukses
-   User menunda pembayaran, kemudian melanjutkan dan bayar, tetapi status tetap "Belum Lunas"

**Root Cause**:
Controller hanya membaca data statis dari database lokal tanpa melakukan re-verifikasi ke Payment Gateway (Midtrans) saat user mengakses kembali transaksi yang statusnya 'unpaid'.

**Solusi Implementasi**:

1. **File**: `app/Http/Controllers/BookingController.php`
    - **Method**: `checkBookingAuto()`, `bookingFinished()`, `checkBookingDetails()`
2. **Perubahan**:
    - Ditambahkan verifikasi real-time ke Midtrans setiap kali user mengakses transaksi yang masih unpaid
    - Menggunakan `MidtransService::getStatus()` untuk mengecek status terbaru dari gateway
    - Memanggil `syncFromStatus()` untuk update snapshot gateway data
    - Jika status sudah `settlement` atau `capture`, langsung finalisasi dengan `finalizePaidSubscription()`
    - Refresh data subscription setelah finalisasi

**Code Flow**:

```php
// Cek jika masih unpaid dan ada gateway_order_id
if (!$subscription->is_paid && $subscription->gateway_order_id) {
    // 1. Ambil status terbaru dari Midtrans
    $status = $midtransService->getStatus($subscription->gateway_order_id);

    // 2. Sync snapshot ke database
    $midtransService->syncFromStatus($subscription, $status);

    // 3. Jika sudah paid, finalisasi
    if (in_array($txStatus, ['settlement', 'capture'], true)) {
        $bookingService->finalizePaidSubscription($subscription, [...]);
        $subscription->refresh();
    }
}
```

---

### BUG-002: Inkonsistensi Flash Message (HIGH)

**Masalah**:

-   User melihat notifikasi "Pesanan telah dibayar" meskipun status masih "Menunggu Pembayaran"
-   False positive notification sebelum pembayaran benar-benar dikonfirmasi

**Root Cause**:
Flash message "Success" dikirim ke session sebelum transaksi database benar-benar di-commit atau tanpa validasi kondisi yang tepat.

**Solusi Implementasi**:

1. **File**: `app/Http/Controllers/BookingController.php`
    - **Method**: `bookingFinished()`
2. **Perubahan**:
    - Flash message success HANYA dikirim setelah verifikasi `$productSubscription->is_paid === true`
    - Flash message ditampilkan setelah refresh data dari database

**Code**:

```php
// Flash message hanya muncul jika benar-benar sudah paid
if ($productSubscription->is_paid) {
    session()->flash('toast', [
        'type' => 'success',
        'title' => 'Pembayaran Berhasil',
        'message' => 'Transaksi Anda telah dikonfirmasi. Terima kasih!'
    ]);
}
```

---

### TASK-001: Perbaikan Logic Tampilan Status (MEDIUM)

**Masalah**:

-   Logic status di Blade mencampuradukkan boolean `is_paid` dan string `status` tanpa hierarki yang jelas
-   User bingung membedakan status saat melihat list langganan

**Root Cause**:
Pengecekan status tidak terstruktur dengan baik dan tidak ada prioritas yang jelas.

**Solusi Implementasi**:

1. **File**: `resources/views/profile/partials/subscriptions-content.blade.php`
    - **Section**: Loop `@foreach($subscriptions as $s)`
2. **Perubahan**:
    - Refactor logika status dengan hierarki yang ketat:
        1. **Priority 1**: Cek `status == 'cancelled'` → Status: Dibatalkan
        2. **Priority 2**: Cek `is_paid == true` OR `status == 'paid'` → Status: Lunas
        3. **Priority 3**: Sisanya → Status: Belum Lunas
    - Tambahkan teks "Klik untuk cek status" pada kartu yang statusnya 'unpaid'

**Code**:

```php
// Priority 1: Check if cancelled
if (!empty($s->status) && $s->status == 'cancelled') {
    $status = 'cancelled';
    $statusText = 'Dibatalkan';
    $statusClasses = 'bg-red-100 text-red-800';
}
// Priority 2: Check if paid
elseif ($s->is_paid || (!empty($s->status) && $s->status == 'paid')) {
    $status = 'paid';
    $statusText = 'Lunas';
    $statusClasses = 'bg-green-100 text-green-800';
}
// Priority 3: Unpaid (default)
```

3. **UI Enhancement**:

```blade
@if($status === 'unpaid')
<span class="text-xs text-patungan-grey italic">Klik untuk cek status</span>
@endif
```

---

## 📋 Files Modified

1. **app/Http/Controllers/BookingController.php**

    - Modified methods:
        - `checkBookingAuto()` - Added payment verification
        - `bookingFinished()` - Added payment verification + flash message fix
        - `checkBookingDetails()` - Added payment verification

2. **resources/views/profile/partials/subscriptions-content.blade.php**
    - Refactored status logic with proper hierarchy
    - Added "Klik untuk cek status" hint for unpaid items

---

## 🔧 Technical Details

### Dependencies Used

-   `MidtransService` - untuk komunikasi dengan Payment Gateway
-   `BookingService` - untuk finalisasi pembayaran
-   `Log` facade - untuk logging error handling

### Error Handling

Semua API call ke Midtrans dibungkus dalam try-catch block:

```php
try {
    // Payment verification logic
} catch (\Exception $e) {
    Log::warning('Failed to verify payment status', [
        'context' => '...',
        'error' => $e->getMessage()
    ]);
}
```

### Idempotency

Fungsi `finalizePaidSubscription()` sudah idempotent, sehingga aman dipanggil berkali-kali tanpa efek samping.

---

## ✅ Testing Checklist

### BUG-001 Testing

-   [ ] User menunda pembayaran
-   [ ] User melanjutkan pembayaran melalui link/QRIS
-   [ ] User membayar melalui gateway
-   [ ] User kembali ke halaman detail pesanan
-   [ ] **Expected**: Status otomatis update menjadi "Lunas"

### BUG-002 Testing

-   [ ] User menunda pembayaran
-   [ ] User mengakses detail pesanan (status masih unpaid)
-   [ ] **Expected**: TIDAK ada notifikasi "Pembayaran Berhasil"
-   [ ] User melakukan pembayaran
-   [ ] User dialihkan ke halaman finished
-   [ ] **Expected**: Ada notifikasi "Pembayaran Berhasil" hanya jika is_paid = true

### TASK-001 Testing

-   [ ] Buka halaman "Langganan Saya"
-   [ ] Lihat list langganan dengan berbagai status
-   [ ] **Expected**: Status ditampilkan dengan hierarki: Cancelled > Lunas > Belum Lunas
-   [ ] Untuk item "Belum Lunas", harus ada teks "Klik untuk cek status"
-   [ ] Klik pada kartu "Belum Lunas"
-   [ ] **Expected**: Trigger pengecekan pembayaran dan update status jika sudah paid

---

## 🚀 Deployment Notes

1. **No Migration Required** - Hanya perubahan logic dan view
2. **No Config Changes** - Menggunakan konfigurasi Midtrans yang sudah ada
3. **Backward Compatible** - Tidak merusak flow existing
4. **Performance Impact** - Minimal (hanya API call saat user akses unpaid transaction)

---

## 📊 Impact Analysis

### Before Fix

-   ❌ Status stuck di "Belum Lunas" meskipun sudah bayar
-   ❌ False positive notification
-   ❌ User confusion tentang status transaksi

### After Fix

-   ✅ Real-time payment verification
-   ✅ Accurate status updates
-   ✅ Correct notification timing
-   ✅ Clear status hierarchy
-   ✅ Better user guidance (hint text)

---

## 🔒 Security Considerations

1. **Authorization**: Tetap menggunakan `$this->authorize('view', $productSubscription)`
2. **Signed URLs**: Tetap menggunakan signed URL untuk auto-check
3. **Error Handling**: Error tidak expose sensitive info (hanya log di backend)
4. **Idempotency**: Aman dari duplicate payment finalization

---

## 📞 Support

Jika ada pertanyaan atau issue terkait fix ini:

1. Check logs di `storage/logs/laravel.log` untuk payment verification errors
2. Pastikan Midtrans credentials valid di `.env`
3. Verify webhook Midtrans sudah setup dengan benar

---

**Status**: ✅ COMPLETED  
**Tested**: Pending manual testing  
**Reviewed**: Pending code review
