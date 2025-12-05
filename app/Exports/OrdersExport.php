<?php

namespace App\Exports;

use App\Models\ProductSubscription;

class OrdersExport
{
    public static function export($query = null)
    {
        $query = $query ?? ProductSubscription::query();

        $orders = $query->with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Create CSV content
        $csvData = [];

        // Headers
        $csvData[] = [
            'Order ID',
            'Customer Name',
            'Email',
            'Phone',
            'Product',
            'Duration (Days)',
            'Price per Day',
            'Total Amount',
            'Payment Status',
            'Delivery Status',
            'Order Date',
            'Paid Date',
            'Sent Date',
        ];

        // Data rows
        foreach ($orders as $subscription) {
            // Determine payment status
            $paymentStatus = 'Pending';
            if ($subscription->is_paid) {
                $paymentStatus = 'Paid';
            } elseif ($subscription->qris_expires_at && $subscription->qris_expires_at->isPast()) {
                $paymentStatus = 'Expired';
            }

            $csvData[] = [
                $subscription->booking_trx_id,
                $subscription->user->name ?? '-',
                $subscription->user->email ?? '-',
                $subscription->phone ? '+62' . ltrim($subscription->phone, '0') : '-',
                $subscription->product->name ?? '-',
                $subscription->duration,
                number_format($subscription->price, 0, ',', '.'),
                number_format($subscription->total_amount, 0, ',', '.'),
                $paymentStatus,
                ucfirst($subscription->sent_status),
                $subscription->created_at->format('d M Y H:i'),
                $subscription->paid_at ? $subscription->paid_at->format('d M Y H:i') : '-',
                $subscription->sent_at ? $subscription->sent_at->format('d M Y H:i') : '-',
            ];
        }

        return $csvData;
    }

    public static function generateCSV($data)
    {
        $output = fopen('php://temp', 'r+');

        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}
