<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Product;
use App\Models\ProductSubscription;
use App\Services\MayarService;

echo "=== TEST MAYAR INTEGRATION ===" . PHP_EOL . PHP_EOL;

// Ambil user pertama
$user = User::first();
if (!$user) {
    echo "ERROR: No user found!" . PHP_EOL;
    exit(1);
}
echo "User: {$user->name} (ID: {$user->id})" . PHP_EOL;

// Ambil product Netflix
$product = Product::where('slug', 'netflix')->first();
if (!$product) {
    echo "ERROR: Product Netflix tidak ditemukan!" . PHP_EOL;
    exit(1);
}
echo "Product: {$product->name} (ID: {$product->id})" . PHP_EOL;

// Ambil package pertama
$package = $product->packages()->first();
if (!$package) {
    echo "ERROR: Package tidak ditemukan!" . PHP_EOL;
    exit(1);
}
echo "Package: {$package->name} (ID: {$package->id})" . PHP_EOL;

// Ambil detail pertama
$detail = $package->details()->first();
if (!$detail) {
    echo "ERROR: Package detail tidak ditemukan!" . PHP_EOL;
    exit(1);
}
echo "Detail: {$detail->duration_value} {$detail->duration_unit} - Rp " . number_format($detail->price, 0, ',', '.') . PHP_EOL . PHP_EOL;

// Buat subscription baru
echo "Creating subscription..." . PHP_EOL;
try {
    $subscription = ProductSubscription::create([
        'user_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'phone' => $user->phone ?? '+6281234567890',
        'product_id' => $product->id,
        'product_package_id' => $package->id,
        'product_package_detail_id' => $detail->id,
        'duration' => $detail->duration_value,
        'price' => $detail->price,
        'total_amount' => $detail->price,
        'payment_method' => 'qris',
        'payment_gateway' => 'mayar',
        'is_paid' => false,
        'gateway_order_id' => 'TEST-' . now()->format('YmdHis') . '-' . $product->id . '-' . strtoupper(substr(md5(rand()), 0, 4)),
    ]);

    echo "✓ Subscription created!" . PHP_EOL;
    echo "  Booking TRX ID: {$subscription->booking_trx_id}" . PHP_EOL;
    echo "  Gateway Order ID: {$subscription->gateway_order_id}" . PHP_EOL . PHP_EOL;

    // Test Mayar Dynamic QR (tampilkan QR langsung)
    echo "Testing Mayar Dynamic QR API..." . PHP_EOL;
    $mayar = app(MayarService::class);

    $result = $mayar->createQrisCharge($subscription);

    echo "✓ SUCCESS!" . PHP_EOL;
    echo "  QR URL: {$result['qr_url']}" . PHP_EOL;
    echo "  Payment ID: {$result['payment_id']}" . PHP_EOL;
    echo "  Expires At: {$result['expires_at']}" . PHP_EOL . PHP_EOL;

    echo "Customer Data (saved in our database):" . PHP_EOL;
    echo "  Name: {$subscription->name}" . PHP_EOL;
    echo "  Email: {$subscription->email}" . PHP_EOL;
    echo "  Phone: {$subscription->phone}" . PHP_EOL . PHP_EOL;

    echo "=== TEST COMPLETED SUCCESSFULLY ===" . PHP_EOL;
} catch (\Exception $e) {
    echo PHP_EOL . "✗ ERROR: " . $e->getMessage() . PHP_EOL . PHP_EOL;
    echo "File: " . $e->getFile() . " (Line " . $e->getLine() . ")" . PHP_EOL . PHP_EOL;
    echo "Stack Trace:" . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}
