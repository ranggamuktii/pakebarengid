<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use App\Models\Product;
use App\Exports\OrdersExport;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\ExportAction;
use Filament\Tables\Table;
use Filament\Tables\Actions\ExportBulkAction;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;

/**
 * Display a paginated table of the latest product subscription orders.
 *
 * This table shows key fields from each subscription, including the ID,
 * customer email, associated product, total amount, payment status and
 * created date. A date range filter is included so that administrators can
 * narrow the results to a specific period.
 */
class LatestOrders extends TableWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 4;

    protected static ?string $heading = '📦 Latest Orders';
    protected static ?string $description = 'Recent product subscriptions and transactions';

    /**
     * Configure the query used to fetch the table records.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query($this->getQuery())
            ->columns($this->getColumns())
            ->filters($this->getFilters())
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->poll('30s')
            ->striped()
            ->recordActions([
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

                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(function (ProductSubscription $record) {
                        $phone = '62' . ltrim($record->phone ?? '', '0');
                        return 'https://wa.me/' . $phone;
                    }, shouldOpenInNewTab: true)
                    ->visible(fn(ProductSubscription $record) => filled($record->phone)),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        $data = OrdersExport::export($this->getQuery());
                        $csv = OrdersExport::generateCSV($data);

                        return response()->streamDownload(function () use ($csv) {
                            echo $csv;
                        }, 'orders-' . now()->format('Y-m-d-His') . '.csv', [
                            'Content-Type' => 'text/csv',
                            'Content-Disposition' => 'attachment; filename="orders-' . now()->format('Y-m-d-His') . '.csv"',
                        ]);
                    }),
            ]);
    }

    /**
     * Build the base query for the table.
     */
    protected function getQuery(): Builder
    {
        return ProductSubscription::query()
            ->with([
                'user:id,name,email',
                'product:id,name,photo',
            ]);
    }

    /**
     * Define the columns displayed in the table.
     *
     * @return array<int, \Filament\Tables\Columns\Column>
     */
    protected function getColumns(): array
    {
        return [
            // Index number column
            TextColumn::make('index')
                ->label('#')
                ->rowIndex(),

            // Product photo
            ImageColumn::make('product.photo')
                ->label('Photo')
                ->disk('public')
                ->size(50)
                ->circular()
                ->getStateUsing(fn(?ProductSubscription $record): ?string => $record?->product?->photo)
                ->defaultImageUrl(url('/images/no-image.png')),

            // Booking ID
            TextColumn::make('booking_trx_id')
                ->label('Order ID')
                ->searchable()
                ->sortable()
                ->copyable()
                ->weight('bold')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary'),

            // Customer info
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

            // Product name
            TextColumn::make('product.name')
                ->label('Product')
                ->searchable()
                ->sortable()
                ->icon('heroicon-o-cube')
                ->description(fn(?ProductSubscription $record): string => ($record?->duration ?? 0) . ' days'),

            // Total price
            TextColumn::make('total_amount')
                ->label('Amount')
                ->money('IDR', true)
                ->sortable()
                ->weight('semibold')
                ->color('success')
                ->icon('heroicon-o-banknotes'),

            // Payment status with attractive badges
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
                }),

            // Delivery status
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

            // Created date
            TextColumn::make('created_at')
                ->label('Date')
                ->dateTime('d M Y, H:i')
                ->sortable()
                ->description(fn(?ProductSubscription $record): string => $record?->created_at?->diffForHumans() ?? '')
                ->icon('heroicon-o-clock'),
        ];
    }

    /**
     * Define the filters available for the table.
     *
     * A date range filter allows narrowing down the table records by
     * specifying a start and end date. The query callback applies
     * conditions only when values are provided.
     */
    protected function getFilters(): array
    {
        return [
            // Payment Status Filter
            SelectFilter::make('payment_status')
                ->label('Payment Status')
                ->options([
                    'paid' => '✓ Paid',
                    'pending' => '⏳ Pending',
                    'expired' => '✗ Expired',
                ])
                ->query(function (Builder $query, array $data) {
                    if (!isset($data['value'])) {
                        return $query;
                    }

                    return match ($data['value']) {
                        'paid' => $query->where('is_paid', true),
                        'pending' => $query->where('is_paid', false)
                            ->where(function ($q) {
                                $q->whereNull('qris_expires_at')
                                    ->orWhere('qris_expires_at', '>', now());
                            }),
                        'expired' => $query->where('is_paid', false)
                            ->where('qris_expires_at', '<', now()),
                        default => $query,
                    };
                })
                ->indicator('Payment'),

            // Product Filter
            SelectFilter::make('product')
                ->label('Product')
                ->relationship('product', 'name')
                ->searchable()
                ->preload()
                ->indicator('Product'),

            // Delivery Status Filter
            SelectFilter::make('sent_status')
                ->label('Delivery Status')
                ->options([
                    'sent' => '✓ Sent',
                    'pending' => 'Pending',
                ])
                ->indicator('Delivery'),

            // Date Range Filter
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
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['from'], function (Builder $query, $date) {
                            $query->whereDate('created_at', '>=', $date);
                        })
                        ->when($data['until'], function (Builder $query, $date) {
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
        ];
    }
}
