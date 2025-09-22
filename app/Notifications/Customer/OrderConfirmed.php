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
            now()->addDays(30), // Perpanjang durasi link untuk kenyamanan customer
            ['booking_trx_id' => $s->booking_trx_id]
        );

        return (new MailMessage)
            // 1. Subject yang menarik perhatian dengan emoji
            ->subject("✅ Pesanan Anda di Pakebareng (#{$s->booking_trx_id}) Telah Dikonfirmasi!")
            ->greeting('Terima Kasih, ' . $s->name . '!')
            ->line('Pesanan Anda telah berhasil kami konfirmasi. Kami sangat senang Anda memilih layanan kami.')

            // 2. Tombol Aksi utama di bagian atas agar mudah diakses
            ->action('Lihat Detail & Status Pesanan', $signedUrl)
            ->line('---') // Garis pemisah

            // 3. Ringkasan pesanan dalam format tabel yang rapi
            ->line('**Berikut adalah ringkasan pesanan Anda:**')
            ->table(
                [
                    'Deskripsi',
                    'Detail' // Header tabel
                ],
                [
                    // Baris-baris data
                    ['ID Pesanan', "`{$s->booking_trx_id}`"],
                    ['Produk Dipesan', $s->product?->name ?? '-'],
                    ['Tanggal Pesanan', $s->created_at?->format('d F Y, H:i') . ' WIB'],
                    ['Total Pembayaran', '**Rp ' . number_format((int) $s->total_amount, 0, ',', '.') . '**'],
                ]
            )

            // 4. Panel untuk informasi tambahan yang penting
            ->panel(
                "**Informasi Penting (Simpan Untuk Garansi):**\n" .
                    "Mohon lakukan *screenshot (tangkap layar)* halaman profil Akun Anda di website kami. Simpan bukti ini untuk mempermudah proses klaim garansi di kemudian hari jika diperlukan."
            )
            ->line('Jika Anda memiliki pertanyaan, jangan ragu untuk membalas email ini atau menghubungi customer support kami.')

            // 5. Gunakan salutation untuk penutup yang lebih formal
            ->salutation('Hormat kami, Tim Pakebareng');
    }
}
