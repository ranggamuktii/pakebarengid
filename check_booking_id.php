<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ProductSubscription;

$today = now()->format('ymd'); // 251211
$pattern = "PB{$today}%";

$records = ProductSubscription::where('booking_trx_id', 'LIKE', $pattern)
    ->orderBy('booking_trx_id')
    ->get(['booking_trx_id', 'user_id', 'product_id', 'total_amount', 'is_paid', 'created_at']);

echo "=== BOOKING TRX ID HARI INI (PB{$today}%) ===\n\n";

if ($records->isEmpty()) {
    echo "Tidak ada record.\n";
} else {
    echo "Total: " . $records->count() . " records\n\n";
    foreach ($records as $rec) {
        echo sprintf(
            "%s | User:%d | Product:%d | Rp%d | Paid:%s | %s\n",
            $rec->booking_trx_id,
            $rec->user_id,
            $rec->product_id,
            $rec->total_amount,
            $rec->is_paid ? 'YES' : 'NO',
            $rec->created_at->format('Y-m-d H:i:s')
        );
    }
}
