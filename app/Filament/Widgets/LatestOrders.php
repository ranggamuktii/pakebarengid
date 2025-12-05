<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use Filament\Actions\Action;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\Filter;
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
            ->paginated([10])
            ->recordActions([
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Detail Pesanan')
                    ->modalWidth('4xl')
                    ->modalContent(fn(ProductSubscription $record) => view(
                        'filament.modals.subscription-detail-v3',
                        ['record' => $record]
                    )),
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
                'product:id,name',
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
                ->label('Nomor')
                ->rowIndex(),

            // Booking ID
            TextColumn::make('booking_trx_id')
                ->label('ID Pesanan')
                ->searchable()
                ->sortable()
                ->copyable(),

            // Customer email
            TextColumn::make('user.email')
                ->label('Email')
                ->searchable()
                ->sortable(),

            // Product name
            TextColumn::make('product.name')
                ->label('Produk')
                ->searchable()
                ->sortable(),

            // Total price
            TextColumn::make('total_amount')
                ->label('Harga')
                ->money('IDR', true)
                ->sortable(),

            // Payment status with badge
            BadgeColumn::make('payment_status')
                ->label('Status')
                ->getStateUsing(function (ProductSubscription $record) {
                    if ($record->is_paid) {
                        return 'paid';
                    }
                    // Check if expired (payment deadline passed and still pending)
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
                    'paid' => 'Paid',
                    'pending' => 'Pending',
                    'expired' => 'Expired',
                    default => $state,
                })
                ->sortable(),

            // Created date
            TextColumn::make('created_at')
                ->label('Tanggal')
                ->dateTime('d M Y H:i')
                ->sortable(),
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
            Filter::make('created_at')
                ->form([
                    DatePicker::make('from')
                        ->label('From'),
                    DatePicker::make('until')
                        ->label('Until'),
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
                        $indicators[] = 'From ' . $data['from'];
                    }
                    if ($data['until'] ?? null) {
                        $indicators[] = 'Until ' . $data['until'];
                    }
                    return $indicators;
                }),
        ];
    }
}
