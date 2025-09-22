<?php

namespace App\Notifications\Admin;

use App\Models\ProductSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSubscriptionCreated extends Notification
{
    use Queueable;

    public function __construct(public ProductSubscription $subscription) {}

    public function via(object $notifiable): array
    {
        return ['database']; // simpan ke tabel notifications
    }

    public function toDatabase(object $notifiable): array
    {
        $sub = $this->subscription;

        // URL ke admin (opsional; sesuaikan path & resource Anda)
        $adminUrl = url(sprintf(
            '/%s/product-subscriptions/%d',
            env('ADMIN_PATH', 'admin'),
            $sub->id
        ));

        return [
            'title'   => 'Pesanan baru',
            'message' => sprintf(
                '%s (%s) membuat pesanan #%s senilai Rp %s',
                $sub->name,
                $sub->email,
                $sub->booking_trx_id,
                number_format((int)$sub->total_amount, 0, ',', '.')
            ),
            'url'     => $adminUrl,
            'trx'     => $sub->booking_trx_id,
            'product' => $sub->product?->name,
            'created' => $sub->created_at?->toDateTimeString(),
        ];
    }
}
