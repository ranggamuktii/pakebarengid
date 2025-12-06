<?php

namespace App\Filament\Resources\ProductSubscriptions\Tables;

use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use App\Models\ProductSubscription;
use App\Models\User;
use App\Events\BookingMarkedAsSent;
use App\Notifications\BookingSentNotification;
use Filament\Notifications\Notification;
use App\Exports\OrdersExport;

class ProductSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('index')
                    ->label('#')
                    ->rowIndex(),

                ImageColumn::make('product.photo')
                    ->disk('public')
                    ->label('Photo')
                    ->size(50)
                    ->circular()
                    ->defaultImageUrl(url('/images/no-image.png')),

                TextColumn::make('booking_trx_id')
                    ->label('Order ID')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('primary'),

                TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable()
                    ->description(fn(?ProductSubscription $record): string => $record?->user?->email ?? '')
                    ->icon('heroicon-o-user-circle'),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-cube')
                    ->description(fn(?ProductSubscription $record): string => ($record?->duration ?? 0) . ' days'),

                TextColumn::make('total_amount')
                    ->label('Amount')
                    ->money('IDR', true)
                    ->sortable()
                    ->weight('semibold')
                    ->color('success')
                    ->icon('heroicon-o-banknotes'),

                BadgeColumn::make('payment_status')
                    ->label('Payment')
                    ->getStateUsing(function (ProductSubscription $record) {
                        if ($record->is_paid) {
                            return 'paid';
                        }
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
                    ->icons([
                        'heroicon-o-check-circle' => 'paid',
                        'heroicon-o-clock' => 'pending',
                        'heroicon-o-x-circle' => 'expired',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid' => '✓ Paid',
                        'pending' => '⏳ Pending',
                        'expired' => '✗ Expired',
                        default => $state,
                    })
                    ->sortable(),

                BadgeColumn::make('sent_status')
                    ->label('Delivery')
                    ->colors([
                        'success' => 'sent',
                        'gray' => 'pending',
                    ])
                    ->icons([
                        'heroicon-o-paper-airplane' => 'sent',
                        'heroicon-o-inbox' => 'pending',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'sent' => '✓ Sent',
                        'pending' => 'Pending',
                        default => $state,
                    })
                    ->visible(fn(?ProductSubscription $record): bool => $record?->is_paid ?? false),

                TextColumn::make('created_at')
                    ->label('Order Date')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->description(fn(?ProductSubscription $record): string => $record?->created_at?->diffForHumans() ?? '')
                    ->icon('heroicon-o-clock'),

                TextColumn::make('paid_at')
                    ->label('Paid At')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('-'),

                TextColumn::make('sent_at')
                    ->label('Sent At')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('-'),

                TextColumn::make('qris_expires_at')
                    ->label('QRIS Expires')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color(fn(?ProductSubscription $record): string => (!$record?->qris_expires_at || $record->is_paid) ? 'gray' : ($record->qris_expires_at->isPast() ? 'danger' : 'warning'))
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->indicator('Product'),

                SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'paid' => '✓ Paid',
                        'pending' => '⏳ Pending',
                        'expired' => '✗ Expired',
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
                    })
                    ->indicator('Payment'),

                SelectFilter::make('sent_status')
                    ->label('Delivery Status')
                    ->options([
                        'sent' => '✓ Sent',
                        'pending' => 'Pending',
                    ])
                    ->indicator('Delivery'),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')
                            ->label('From Date')
                            ->placeholder('Start date')
                            ->native(false)
                            ->displayFormat('d M Y'),
                        DatePicker::make('until')
                            ->label('Until Date')
                            ->placeholder('End date')
                            ->native(false)
                            ->displayFormat('d M Y'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], function ($query, $date) {
                                $query->whereDate('created_at', '>=', $date);
                            })
                            ->when($data['until'], function ($query, $date) {
                                $query->whereDate('created_at', '<=', $date);
                            });
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators['from'] = 'From: ' . $data['from'];
                        }
                        if ($data['until'] ?? null) {
                            $indicators['until'] = 'Until: ' . $data['until'];
                        }
                        return $indicators;
                    }),

                TrashedFilter::make(),
            ])
            ->filtersFormColumns(2)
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

                Action::make('view')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn(ProductSubscription $record) => '📋 Order #' . $record->booking_trx_id)
                    ->modalWidth('5xl')
                    ->modalContent(fn(ProductSubscription $record) => view(
                        'filament.modals.subscription-detail-v3',
                        ['record' => $record]
                    )),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function (Table $table) {
                        $query = $table->getFilteredQuery();
                        $data = OrdersExport::export($query);
                        $csv = OrdersExport::generateCSV($data);

                        return response()->streamDownload(function () use ($csv) {
                            echo $csv;
                        }, 'subscriptions-' . now()->format('Y-m-d-His') . '.csv', [
                            'Content-Type' => 'text/csv',
                            'Content-Disposition' => 'attachment; filename="subscriptions-' . now()->format('Y-m-d-His') . '.csv"',
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->poll('30s')
            ->paginated([10, 25, 50, 100]);
    }

    protected static function generateWhatsAppUrl(ProductSubscription $record): string
    {
        $phone = $record->phone ?? '';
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
