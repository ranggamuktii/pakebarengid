<?php

namespace App\Filament\Resources\ProductSubscriptions\Tables;

use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use App\Models\ProductSubscription;
use App\Models\User;
use App\Events\BookingMarkedAsSent;
use App\Notifications\BookingSentNotification;
use Filament\Notifications\Notification;

class ProductSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('product.photo')
                    ->disk('public')
                    ->label('Photo')
                    ->size(60),

                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('user.name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('booking_trx_id')
                    ->label('ID Pesanan')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->getStateUsing(function (ProductSubscription $record) {
                        if ($record->is_paid) {
                            return 'paid';
                        }
                        // Check if expired
                        if ($record->qris_expires_at && $record->qris_expires_at->isPast() && !$record->is_paid) {
                            return 'expired';
                        }
                        return 'pending';
                    })
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'pending',
                        'danger' => 'expired',
                    ])
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name'),
                SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'paid' => 'Paid',
                        'pending' => 'Pending',
                        'expired' => 'Expired',
                    ])
                    ->query(function ($query, $state) {
                        if ($state['value'] === 'paid') {
                            return $query->where('is_paid', true);
                        }
                        if ($state['value'] === 'pending') {
                            return $query->where('is_paid', false)
                                ->where(function ($q) {
                                    $q->whereNull('qris_expires_at')
                                        ->orWhere('qris_expires_at', '>', now());
                                });
                        }
                        if ($state['value'] === 'expired') {
                            return $query->where('is_paid', false)
                                ->where('qris_expires_at', '<', now());
                        }
                    }),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('Kirim via WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(function (ProductSubscription $record) {
                        return static::generateWhatsAppUrl($record);
                    }, shouldOpenInNewTab: true)
                    ->visible(fn(ProductSubscription $record) => $record->is_paid && $record->sent_status !== 'sent'),

                Action::make('mark_as_sent')
                    ->label('Tandai Sudah Dikirim')
                    ->icon('heroicon-o-check-badge')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pengiriman')
                    ->modalDescription('Apakah Anda yakin sudah mengirim detail akun via WhatsApp ke pelanggan ini?')
                    ->modalSubmitActionLabel('Ya, Sudah Dikirim')
                    ->modalCancelActionLabel('Batal')
                    ->action(function (ProductSubscription $record) {
                        $record->update([
                            'sent_status' => 'sent',
                            'sent_at' => now(),
                        ]);

                        // Fire event
                        event(new BookingMarkedAsSent($record));

                        // Send notification to user
                        if ($record->user) {
                            $record->user->notify(new BookingSentNotification($record, 'user'));
                        }

                        // Send notification to admins
                        $admins = User::where('is_admin', true)
                            ->orWhere('role', 'admin')
                            ->get();
                        foreach ($admins as $admin) {
                            $admin->notify(new BookingSentNotification($record, 'admin'));
                        }

                        Notification::make()
                            ->title('Berhasil!')
                            ->body('Pesanan telah ditandai sebagai terkirim')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(ProductSubscription $record) => $record->is_paid)
                    ->disabled(fn(ProductSubscription $record) => $record->sent_status === 'sent'),

                Action::make('view')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Detail Product Subscription')
                    ->modalWidth('3xl')
                    ->modalContent(fn(ProductSubscription $record) => view(
                        'filament.modals.subscription-detail',
                        ['record' => $record]
                    )),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    protected static function generateWhatsAppUrl(ProductSubscription $record): string
    {
        $phone = $record->user->phone ?? '';
        // Remove leading 0 and add 62
        $phone = '62' . ltrim($phone, '0');

        $message = self::generateWhatsAppMessage($record);

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }

    protected static function generateWhatsAppMessage(ProductSubscription $record): string
    {
        $startDate = $record->created_at->format('d M Y');
        $endDate = $record->created_at->addDays($record->duration)->format('d M Y');

        return "Halo *{$record->name}*,

Terima kasih telah menyewa di *PakeBareng*! 🎉

📦 *Detail Pesanan:*
- ID Pesanan: {$record->booking_trx_id}
- Produk: {$record->product->name}
- Durasi Sewa: {$record->duration} hari
- Total Harga: Rp " . number_format($record->total_amount, 0, ',', '.') . "

🔐 *Informasi Akun:*
- Email: {$record->product->account_email}
- Password: {$record->product->account_password}

⚠️ *PENTING - Garansi & Ketentuan:*
1. Jangan ubah password atau data akun
2. Jangan login dari perangkat lain
3. Garansi berlaku jika mengikuti aturan
4. Maksimal {$record->product->max_users} perangkat
5. Simpan kredensial dengan aman

📅 *Masa Aktif:*
- Mulai: {$startDate}
- Berakhir: {$endDate}

💡 *Catatan:*
- Perpanjangan hubungi kami H-2 sebelum expired
- Ada pertanyaan? Chat kami langsung

Selamat menggunakan! 😊

_PakeBareng - Rental Made Easy_";
    }
}
