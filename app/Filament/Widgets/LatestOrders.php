<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;

/**
 * Display a paginated table of the latest product subscription orders.
 *
 * This table shows key fields from each subscription, including the ID,
 * customer name, associated product, total amount, payment status and
 * created date. A date range filter is included so that administrators can
 * narrow the results to a specific period. The table only includes a
 * handful of records and is primarily intended for high-level monitoring.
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
            // Provide an edit action that automatically routes to the resource edit page
            ->recordActions([
                EditAction::make(),
            ])
            ->headerActions([])
            ->toolbarActions([
                BulkActionGroup::make([ /* Bulk actions could be added here */]),
            ]);
    }

    /**
     * Build the base query for the table.
     */
    protected function getQuery(): Builder
    {
        return ProductSubscription::query()
            ->with([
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
            // Show the subscription ID as a reference number for the row
            TextColumn::make('id')
                ->label('Number')
                ->sortable(),

            // Display the booking transaction identifier, if present on the model
            TextColumn::make('booking_trx_id')
                ->label('Booking Trx ID')
                ->searchable()
                ->sortable()
                ->toggleable(),

            // Show the subscriber or customer name
            TextColumn::make('name')
                ->label('Name')
                ->searchable()
                ->sortable(),

            // Show the associated product name via relationship
            TextColumn::make('product.name')
                ->label('Product Name')
                ->sortable()
                ->toggleable(),

            // Display the total order amount formatted as currency
            TextColumn::make('total_amount')
                ->label('Price')
                ->money('IDR', true)
                ->sortable(),

            // Display a human‑readable status (Paid or Pending) instead of a raw boolean
            TextColumn::make('is_paid')
                ->label('Status')
                ->formatStateUsing(fn($state) => $state ? 'Paid' : 'Pending')
                ->sortable(),

            // Show the creation date of the order in a human‑friendly format
            TextColumn::make('created_at')
                ->label('Date')
                ->dateTime('Y-m-d H:i')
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
