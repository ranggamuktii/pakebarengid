<?php

namespace App\Filament\Resources\ProductSubscriptions\Tables;

use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Grid;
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
                    ->size(40),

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
                    ->label('Kirim WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(function (ProductSubscription $record) {
                        return static::generateWhatsAppUrl($record);
                    }, shouldOpenInNewTab: true)
                    ->visible(fn(ProductSubscription $record) => $record->is_paid && $record->sent_status !== 'sent'),

                Action::make('mark_as_sent')
                    ->label('Sudah Dikirim')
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

                ViewAction::make()
                    ->label('Lihat Detail')
                    ->color('info')
                    ->modalHeading(fn($record) => 'Detail - ' . $record->booking_trx_id)
                    ->modalWidth('4xl')
                    ->infolist([
                        Section::make('Informasi Pelanggan')
                            ->icon('heroicon-o-user-circle')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('user.name')->label('Nama Lengkap'),
                                TextEntry::make('user.email')->label('Email')->copyable(),
                                TextEntry::make('phone')
                                    ->label('No. WhatsApp')
                                    ->formatStateUsing(fn($state) => '+62' . ltrim($state ?? '', '0'))
                                    ->copyable(),
                                TextEntry::make('user.created_at')
                                    ->label('Tanggal Daftar')
                                    ->dateTime('d F Y H:i')
                                    ->placeholder('-'),
                            ]),

                        Section::make('Informasi Pesanan')
                            ->icon('heroicon-o-shopping-bag')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('booking_trx_id')
                                    ->label('ID Pesanan')
                                    ->weight('bold')
                                    ->color('primary')
                                    ->copyable(),
                                TextEntry::make('payment_status')
                                    ->label('Status Pembayaran')
                                    ->badge()
                                    ->getStateUsing(
                                        fn(ProductSubscription $record) =>
                                        $record->is_paid ? 'paid' : ($record->qris_expires_at?->isPast() ? 'expired' : 'pending')
                                    )
                                    ->color(fn(string $state): string => match ($state) {
                                        'paid' => 'success',
                                        'pending' => 'warning',
                                        'expired' => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'paid' => 'Paid',
                                        'pending' => 'Pending',
                                        'expired' => 'Expired',
                                        default => $state,
                                    }),
                                TextEntry::make('sent_status')
                                    ->label('Status Pengiriman')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'sent' => 'success',
                                        'pending' => 'warning',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'sent' => 'Terkirim',
                                        'pending' => 'Belum Dikirim',
                                        default => $state,
                                    }),
                                TextEntry::make('created_at')
                                    ->label('Tanggal Booking')
                                    ->dateTime('d F Y H:i'),
                                TextEntry::make('paid_at')
                                    ->label('Tanggal Bayar')
                                    ->dateTime('d F Y H:i')
                                    ->placeholder('-'),
                                TextEntry::make('sent_at')
                                    ->label('Tanggal Dikirim')
                                    ->dateTime('d F Y H:i')
                                    ->placeholder('-'),
                            ]),

                        Section::make('Informasi Produk')
                            ->icon('heroicon-o-cube')
                            ->columns(3)
                            ->schema([
                                ImageEntry::make('product.photo')
                                    ->label('Foto Produk')
                                    ->disk('public')
                                    ->height(80),
                                TextEntry::make('product.name')
                                    ->label('Nama Produk')
                                    ->weight('bold')
                                    ->columnSpan(2),
                                TextEntry::make('product.about')
                                    ->label('Deskripsi')
                                    ->html()
                                    ->limit(150)
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Periode Sewa')
                            ->icon('heroicon-o-calendar-days')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Tanggal Mulai')
                                    ->date('d F Y'),
                                TextEntry::make('end_date')
                                    ->label('Tanggal Selesai')
                                    ->getStateUsing(
                                        fn(ProductSubscription $record) =>
                                        $record->created_at->copy()->addDays($record->duration)
                                    )
                                    ->date('d F Y'),
                                TextEntry::make('duration')
                                    ->label('Durasi Sewa')
                                    ->suffix(' hari'),
                                TextEntry::make('remaining_days')
                                    ->label('Sisa Waktu')
                                    ->badge()
                                    ->getStateUsing(
                                        fn(ProductSubscription $record) =>
                                        max(0, now()->diffInDays($record->created_at->copy()->addDays($record->duration), false))
                                    )
                                    ->suffix(' hari')
                                    ->color(fn($state) => $state > 7 ? 'success' : ($state > 3 ? 'warning' : 'danger')),
                            ]),

                        Section::make('Rincian Harga')
                            ->icon('heroicon-o-currency-dollar')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('price')
                                    ->label('Harga per Hari')
                                    ->money('IDR', true),
                                TextEntry::make('total_amount')
                                    ->label('Total Harga')
                                    ->money('IDR', true)
                                    ->weight('bold')
                                    ->color('success'),
                            ]),

                        Section::make('Kredensial Akun')
                            ->icon('heroicon-o-key')
                            ->description('Informasi login untuk pelanggan')
                            ->visible(fn(ProductSubscription $record) => $record->is_paid)
                            ->columns(2)
                            ->schema([
                                TextEntry::make('product.account_email')
                                    ->label('Email Akun')
                                    ->copyable()
                                    ->placeholder('-'),
                                TextEntry::make('product.account_password')
                                    ->label('Password')
                                    ->copyable()
                                    ->placeholder('-'),
                                TextEntry::make('product.max_devices')
                                    ->label('Maks. Perangkat')
                                    ->suffix(' perangkat')
                                    ->placeholder('-'),
                                TextEntry::make('product.additional_notes')
                                    ->label('Catatan')
                                    ->placeholder('Tidak ada catatan')
                                    ->columnSpanFull(),
                            ]),
                    ]),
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
