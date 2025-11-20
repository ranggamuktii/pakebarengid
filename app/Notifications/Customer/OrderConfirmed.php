<?php

namespace App\Notifications\Customer;

use App\Models\ProductSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class OrderConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ProductSubscription $subscription)
    {
        $this->afterCommit = true; // kirim setelah DB commit
    }

    public function via(object $notifiable): array
    {
        return ['mail']; // kirim via email ke customer
    }

    public function toMail(object $notifiable): MailMessage
    {
        $s = $this->subscription;

        $signedUrl = URL::temporarySignedRoute(
            'front.check_booking_auto',
            now()->addDays(30),
            ['booking_trx_id' => $s->booking_trx_id]
        );

        $productName = $s->product?->name ?? '-';
        $createdText = optional($s->created_at)?->timezone('Asia/Jakarta')?->format('d F Y, H:i') . ' WIB' ?? '-';

        return (new MailMessage)
            ->subject("✅ Pesanan Anda di Pakebareng (#{$s->booking_trx_id}) Telah Dikonfirmasi!")
            ->greeting('Terima Kasih, ' . ($s->name ?? 'Pelanggan') . '!')
            ->line('Pesanan Anda telah berhasil kami konfirmasi. Kami sangat senang Anda memilih layanan kami.')
            ->action('Lihat Detail & Status Pesanan', $signedUrl)
            ->line('—')
            ->line('Ringkasan pesanan Anda:')
            ->line('• ID Pesanan: ' . $s->booking_trx_id)
            ->line('• Produk: ' . $productName)
            ->line('• Tanggal: ' . $createdText)
            ->line('• Total: Rp ' . number_format((int) $s->total_amount, 0, ',', '.'))
            ->line('Informasi Penting (Simpan Untuk Garansi):')
            ->line('Mohon lakukan screenshot halaman profil akun Anda di website kami sebagai bukti klaim garansi jika diperlukan.')
            ->salutation('Hormat kami, Tim Pakebareng');
    }
}
