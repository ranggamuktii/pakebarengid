<?php

namespace App\Notifications\Admin;

use App\Models\ProductSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSubscriptionCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ProductSubscription $subscription)
    {
        // gunakan properti dari trait Queueable — JANGAN dideklarasikan ulang
        $this->afterCommit = true;
    }

    public function via(object $notifiable): array
    {
        // return ['database', 'mail'];
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        $s = $this->subscription;

        return [
            'title'   => 'Pesanan baru',
            'message' => sprintf(
                '%s (%s) membuat pesanan #%s senilai Rp %s',
                $s->name,
                $s->email,
                $s->booking_trx_id,
                number_format((int) $s->total_amount, 0, ',', '.')
            ),
            'url'     => url(sprintf('/%s/product-subscriptions/%d', env('ADMIN_PATH', 'admin'), $s->id)),
            'trx'     => $s->booking_trx_id,
            'product' => $s->product?->name,
            'created' => $s->created_at?->toDateTimeString(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $s   = $this->subscription;
        $url = url(sprintf('/%s/product-subscriptions/%d', env('ADMIN_PATH', 'admin'), $s->id));

        return (new MailMessage)
            ->subject("[Pesanan Baru] Transaksi #{$s->booking_trx_id}")
            ->greeting('Halo Admin,')
            ->line('Sebuah pesanan baru telah masuk melalui website. Ini adalah notifikasi otomatis untuk Anda.')
            ->line('—')
            ->line("ID Transaksi: {$s->booking_trx_id}")
            ->line("Nama Pelanggan: {$s->name}")
            ->line('Total Pembayaran: Rp ' . number_format((int) $s->total_amount, 0, ',', '.'))
            ->action('Lihat Detail Lengkap di Admin Panel', $url)
            ->line('Rincian Lengkap Pesanan:')
            ->line("• Produk: " . ($s->product?->name ?? '-'))
            ->line('• Tanggal Pesanan: ' . optional($s->created_at)->format('d F Y, H:i') . ' WIB')
            ->line('• Email: ' . $s->email)
            ->line('• Telepon: ' . ($s->phone ?? '-'))
            ->salutation('Terima kasih!');
    }
}
