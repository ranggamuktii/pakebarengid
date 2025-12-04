<?php

namespace App\Notifications;

use App\Models\ProductSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingSentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public ProductSubscription $subscription;
    public string $recipientType; // 'admin' or 'user'

    /**
     * Create a new notification instance.
     */
    public function __construct(ProductSubscription $subscription, string $recipientType = 'user')
    {
        $this->subscription = $subscription;
        $this->recipientType = $recipientType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        if ($this->recipientType === 'admin') {
            return (new MailMessage)
                ->subject('Pesanan ' . $this->subscription->booking_trx_id . ' Telah Dikirim')
                ->greeting('Halo Admin,')
                ->line('Detail akun untuk pesanan ' . $this->subscription->booking_trx_id . ' telah dikirim ke pelanggan.')
                ->line('Nama Pelanggan: ' . $this->subscription->name)
                ->line('Produk: ' . $this->subscription->product->name)
                ->action('Lihat Detail', url('/admin/product-subscriptions'))
                ->line('Terima kasih!');
        }

        // For user
        return (new MailMessage)
            ->subject('Akun Anda Sudah Dikirim!')
            ->greeting('Halo ' . $this->subscription->name . ',')
            ->line('Detail akun untuk pesanan ' . $this->subscription->booking_trx_id . ' telah kami kirim via WhatsApp.')
            ->line('Silakan cek pesan WhatsApp Anda untuk mendapatkan kredensial akun.')
            ->line('Produk: ' . $this->subscription->product->name)
            ->line('Durasi: ' . $this->subscription->duration . ' hari')
            ->action('Lihat Pesanan', url('/profile/orders'))
            ->line('Terima kasih telah menggunakan PakeBareng!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        if ($this->recipientType === 'admin') {
            return [
                'title' => 'Pesanan ' . $this->subscription->booking_trx_id . ' Telah Dikirim',
                'body' => 'Detail akun untuk pesanan ' . $this->subscription->booking_trx_id . ' telah dikirim ke pelanggan ' . $this->subscription->name,
                'booking_id' => $this->subscription->booking_trx_id,
                'customer_name' => $this->subscription->name,
            ];
        }

        return [
            'title' => 'Akun Anda Sudah Dikirim!',
            'body' => 'Detail akun untuk pesanan ' . $this->subscription->booking_trx_id . ' telah kami kirim via WhatsApp. Silakan cek pesan Anda.',
            'booking_id' => $this->subscription->booking_trx_id,
        ];
    }
}
