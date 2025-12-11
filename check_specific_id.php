<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ProductSubscription;

$bookingId = 'PB2512111001';

echo "=== CHECKING BOOKING ID: {$bookingId} ===\n\n";

// Check without soft deletes
$normal = ProductSubscription::where('booking_trx_id', $bookingId)->get();
echo "Normal query: " . $normal->count() . " records\n";

// Check with soft deletes
$withTrashed = ProductSubscription::withTrashed()->where('booking_trx_id', $bookingId)->get();
echo "With trashed: " . $withTrashed->count() . " records\n\n";

if ($withTrashed->isNotEmpty()) {
    foreach ($withTrashed as $rec) {
        echo sprintf(
            "ID:%d | User:%d | Product:%d | Rp%d | Paid:%s | Deleted:%s | Created:%s\n",
            $rec->id,
            $rec->user_id,
            $rec->product_id,
            $rec->total_amount,
            $rec->is_paid ? 'YES' : 'NO',
            $rec->deleted_at ? $rec->deleted_at->format('Y-m-d H:i:s') : 'NO',
            $rec->created_at->format('Y-m-d H:i:s')
        );
    }
}
