# Laravel 12 + Mayar QRIS + Manual Invoice PDF

Project contoh Laravel untuk:

-   Payment **QRIS** via **Mayar Payment Gateway**
-   5 produk simple dengan harga di bawah Rp 10 (integer)
-   Auto cek status pembayaran (polling)
-   Menentukan payment method (DANA/GoPay/dll jika `issuer` tersedia)
-   Generate **invoice PDF manual** dengan DomPDF

---

## 1. Teknologi

-   **Laravel**: 12.x
-   **PHP**: 8.2+
-   **Database**: MySQL/MariaDB (atau apa pun yang didukung Laravel)
-   **UI**: Blade + Tailwind CSS (CDN)
-   **Payment Gateway**: Mayar (QRIS)
-   **PDF**: `barryvdh/laravel-dompdf`

---

## 2. Setup Project

### 2.1. Install Laravel

```bash
laravel new laravel-mayar-qris
cd laravel-mayar-qris
```

### 2.2. Install dependency

```bash
composer require barryvdh/laravel-dompdf
```

**Note:** Mayar tidak memiliki PHP SDK, kita menggunakan HTTP client bawaan Laravel (Guzzle).

---

## 3. Konfigurasi Midtrans

### 3.1. `.env`

Tambahkan:

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_QRIS_ACQUIRER=gopay
```

### 3.2. `config/midtrans.php`

```php
<?php

return [
	'server_key'       => env('MIDTRANS_SERVER_KEY'),
	'client_key'       => env('MIDTRANS_CLIENT_KEY'),
	'is_production'    => env('MIDTRANS_IS_PRODUCTION', false),
	'qris_acquirer'    => env('MIDTRANS_QRIS_ACQUIRER', 'gopay'),
];
```

### 3.3. `AppServiceProvider::boot()`

```php
use Midtrans\Config as MidtransConfig;

public function boot(): void
{
	MidtransConfig::$serverKey    = config('midtrans.server_key');
	MidtransConfig::$isProduction = config('midtrans.is_production');
	MidtransConfig::$isSanitized  = true;
	MidtransConfig::$is3ds        = true;
}
```

---

## 4. Database & Model

### 4.1. Products

```bash
php artisan make:model Product -m
```

Migration `products`:

```php
Schema::create('products', function (Blueprint $table) {
	$table->id();
	$table->string('name');
	$table->unsignedInteger('price'); // rupiah (integer)
	$table->timestamps();
});
```

Seeder 5 produk:

```bash
php artisan make:seeder ProductSeeder
```

```php
use App\Models\Product;

public function run(): void
{
	Product::insert([
		['name' => 'Produk 1', 'price' => 5],
		['name' => 'Produk 2', 'price' => 6],
		['name' => 'Produk 3', 'price' => 7],
		['name' => 'Produk 4', 'price' => 8],
		['name' => 'Produk 5', 'price' => 9],
	]);
}
```

Di `DatabaseSeeder`:

```php
$this->call(ProductSeeder::class);
```

### 4.2. Orders

```bash
php artisan make:model Order -m
```

Migration `orders` (inti):

```php
Schema::create('orders', function (Blueprint $table) {
	$table->id();
	$table->string('order_id')->unique();
	$table->foreignId('product_id')->constrained()->cascadeOnDelete();
	$table->unsignedInteger('amount');
	$table->string('payment_method')->nullable(); // DANA/GOPAY/OVO/...
	$table->string('status')->default('pending'); // pending/settlement/expire/...
	$table->text('qris_url')->nullable();
	// opsional: invoice_id/invoice_number untuk keperluan internal
	$table->timestamps();
});
```

Model:

```php
// App\Models\Product
class Product extends Model
{
	protected $fillable = ['name', 'price'];

	public function orders()
	{
		return $this->hasMany(Order::class);
	}
}

// App\Models\Order
class Order extends Model
{
	protected $fillable = [
		'order_id',
		'product_id',
		'amount',
		'payment_method',
		'status',
		'qris_url',
	];

	public function product()
	{
		return $this->belongsTo(Product::class);
	}
}
```

Jalankan:

```bash
php artisan migrate --seed
```

---

## 5. Routing

`routes/web.php`:

```php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');

Route::post('/checkout/{product}', [PaymentController::class, 'checkout'])
	->name('payments.checkout');

Route::get('/payments/{order}', [PaymentController::class, 'show'])
	->name('payments.show');

Route::get('/payments', [PaymentController::class, 'history'])
	->name('payments.history');

Route::get('/payments/{order}/check-status', [PaymentController::class, 'checkStatus'])
	->name('payments.check-status');

Route::get('/payments/{order}/invoice', [PaymentController::class, 'downloadInvoice'])
	->name('payments.invoice');

// Webhook (opsional, kalau sudah punya domain publik)
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
	->name('payments.notification');
```

---

## 6. Controller

### 6.1. ProductController

```php
namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
	public function index()
	{
		$products = Product::all();

		return view('products.index', compact('products'));
	}
}
```

### 6.2. PaymentController (inti)

```php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Midtrans\CoreApi;
use Midtrans\Notification;
use Midtrans\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
	public function checkout(Product $product, Request $request)
	{
		// order_id utk Midtrans
		$orderId = 'ORD-' . now()->format('YmdHis') . '-' . $product->id;

		$order = Order::create([
			'order_id'   => $orderId,
			'product_id' => $product->id,
			'amount'     => $product->price,
			'status'     => 'pending',
		]);

		// Core API QRIS
		$params = [
			'payment_type' => 'qris',
			'transaction_details' => [
				'order_id'     => $orderId,
				'gross_amount' => $product->price,
			],
			'item_details' => [[
				'id'       => (string) $product->id,
				'price'    => $product->price,
				'quantity' => 1,
				'name'     => $product->name,
			]],
			'customer_details' => [
				'first_name' => 'Demo',
				'last_name'  => 'User',
				'email'      => 'demo@example.com',
				'phone'      => '081234567890',
			],
			'qris' => [
				'acquirer' => config('midtrans.qris_acquirer'),
			],
		];

		$response = CoreApi::charge($params);

		// ambil QR URL
		$qrisUrl = null;
		if (!empty($response->actions)) {
			foreach ($response->actions as $action) {
				if (in_array($action->name, ['generate-qr-code-v2', 'generate-qr-code'])) {
					$qrisUrl = $action->url;
					break;
				}
			}
		}

		$order->update([
			'qris_url' => $qrisUrl,
		]);

		return redirect()->route('payments.show', $order);
	}

	public function show(Order $order)
	{
		$oldStatus = $order->status;

		try {
			$midtransStatus = Transaction::status($order->order_id);

			$order->status = $midtransStatus->transaction_status;

			$issuer   = $midtransStatus->issuer   ?? null;
			$acquirer = $midtransStatus->acquirer ?? null;

			$order->payment_method = $issuer
				?? $acquirer
				?? ($midtransStatus->payment_type ?? $order->payment_method);

			$order->save();
		} catch (\Exception $e) {
			// log optional
		}

		if ($oldStatus !== 'settlement' && $order->status === 'settlement') {
			session()->flash('payment_success', 'Pembayaran kamu sudah berhasil dikonfirmasi 🎉');
		}

		$order->load('product');

		return view('payments.show', compact('order'));
	}

	public function checkStatus(Order $order)
	{
		try {
			$midtransStatus = Transaction::status($order->order_id);

			$order->status = $midtransStatus->transaction_status;

			$issuer   = $midtransStatus->issuer   ?? null;
			$acquirer = $midtransStatus->acquirer ?? null;

			$order->payment_method = $issuer
				?? $acquirer
				?? ($midtransStatus->payment_type ?? $order->payment_method);

			$order->save();

			return response()->json([
				'success'        => true,
				'status'         => $order->status,
				'payment_method' => $order->payment_method,
				'message'        => 'Status updated',
			]);
		} catch (\Exception $e) {
			return response()->json([
				'success'        => false,
				'status'         => $order->status,
				'payment_method' => $order->payment_method,
				'message'        => $e->getMessage(),
			], 500);
		}
	}

	public function notification(Request $request)
	{
		$notif = new Notification();

		$orderId           = $notif->order_id;
		$transactionStatus = $notif->transaction_status;
		$paymentType       = $notif->payment_type ?? null;

		$issuer   = $notif->issuer   ?? null;
		$acquirer = $notif->acquirer ?? null;

		$order = Order::where('order_id', $orderId)->first();

		if ($order) {
			$order->status = $transactionStatus;

			$order->payment_method = $issuer
				?? $acquirer
				?? $paymentType
				?? $order->payment_method;

			$order->save();
		}

		return response()->json(['message' => 'ok']);
	}

	public function history()
	{
		$orders = Order::with('product')
			->latest()
			->paginate(10);

		return view('payments.history', compact('orders'));
	}

	public function downloadInvoice(Order $order)
	{
		$order->load('product');

		$pdf = Pdf::loadView('invoices.show', compact('order'));

		return $pdf->download('INVOICE-' . $order->order_id . '.pdf');
	}
}
```

---

## 7. View (ringkas)

### 7.1. Layout dasar `resources/views/layouts/app.blade.php`

-   Navbar: judul + link **Produk** dan **Riwayat**
-   Tailwind via CDN
-   `@yield('content')`

### 7.2. Produk: `resources/views/products/index.blade.php`

-   List semua produk
-   Tombol form `POST` ke `payments.checkout` (Bayar dengan QRIS)

### 7.3. Detail Payment: `resources/views/payments/show.blade.php`

-   Kartu detail:

    -   Produk, total, order_id
    -   Status badge (pending/settlement/expire)
    -   Payment method (DANA/GOPAY/...)
    -   Notifikasi sukses (jika ada session `payment_success` atau `?success=1`)
    -   Tombol **Download Invoice** (jika `status === 'settlement'`)

-   Kartu QRIS:

    -   `<img src="{{ $order->qris_url }}">`
    -   Tombol “Cek Status Pembayaran” + auto polling (JS `fetch(checkStatusUrl)`)

### 7.4. History: `resources/views/payments/history.blade.php`

-   List semua order (paginate)
-   Tampilkan: nama produk, tanggal, status, amount
-   Klik → ke `payments.show`

### 7.5. Invoice PDF: `resources/views/invoices/show.blade.php`

-   HTML + CSS simple, isi:

    -   Header toko
    -   `#{{ $order->order_id }}`
    -   Tanggal, status (PAID/PENDING/EXPIRED)
    -   Data customer (dummy atau real user)
    -   Tabel 1 baris: nama produk, qty 1, harga, total
    -   Total keseluruhan

---

## 8. Alur Kerja

1. User buka `/` → pilih produk → klik “Bayar dengan QRIS”.
2. Backend:

    - buat `orders` (pending),
    - panggil `CoreApi::charge`,
    - simpan `qris_url`.

3. User lihat halaman `payments.show`:

    - QRIS ditampilkan, status `pending`.

4. User bayar via e-wallet (scan QR).
5. App:

    - **Polling** `Transaction::status()` via `checkStatus` (AJAX),
    - update `status` & `payment_method`,
    - jika `settlement` → redirect `?success=1` + tampil notif sukses.

6. User bisa:

    - lihat riwayat transaksi di `/payments`,
    - download invoice PDF di halaman detail pembayaran.

---

## 9. Catatan Penting

-   Di lokal + sandbox tanpa domain publik:

    -   Andalkan **polling** (`checkStatus`) untuk update status.

-   Kalau sudah punya domain publik:

    -   Tambahkan webhook Midtrans (Payment Notification URL → `/midtrans/notification`).

-   QRIS via Core API → tampilan 100% custom, tidak pakai Snap.
-   Invoice: lebih fleksibel pakai **PDF manual** dibanding invoice bawaan Midtrans jika butuh template reusable.

---

Kalau kamu mau versi `.pdf` beneran dari README ini, kamu bisa copy isi di atas ke file `README.md` lalu generate PDF pakai editor favorit (VSCode extension / browser print to PDF).
