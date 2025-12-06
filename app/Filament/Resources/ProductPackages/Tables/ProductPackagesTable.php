<?php

namespace App\Filament\Resources\ProductPackages\Tables;

use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class ProductPackagesTable
{
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('index')
                    ->label('#')
                    ->rowIndex()
                    ->alignCenter(),

                ImageColumn::make('product.photo')
                    ->label('Product')
                    ->disk('public')
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(url('/images/no-image.png')),

                TextColumn::make('product.name')
                    ->label('Product Name')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->icon('heroicon-o-cube'),

                TextColumn::make('name')
                    ->label('Package Name')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-tag')
                    ->description(fn($record) => 'Sort: ' . ($record->sort_order ?? 0)),

                BadgeColumn::make('details_count')
                    ->counts('details')
                    ->label('Variants')
                    ->colors([
                        'danger' => fn($state) => $state === 0,
                        'warning' => fn($state) => $state >= 1 && $state <= 2,
                        'success' => fn($state) => $state > 2,
                    ])
                    ->icon('heroicon-o-list-bullet')
                    ->sortable(),

                IconColumn::make('is_enabled')
                    ->label('Active')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->alignCenter()
                    ->sortable(),

                IconColumn::make('is_default')
                    ->label('Default')
                    ->boolean()
                    ->trueColor('info')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus')
                    ->alignCenter()
                    ->toggleable(),

                IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean()
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-fire')
                    ->falseIcon('heroicon-o-minus')
                    ->alignCenter()
                    ->toggleable(),

                IconColumn::make('is_private')
                    ->label('Private')
                    ->boolean()
                    ->trueColor('purple')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-users')
                    ->alignCenter()
                    ->toggleable(),

                TextColumn::make('seats')
                    ->label('Seats')
                    ->formatStateUsing(fn($state) => $state ?? '-')
                    ->icon('heroicon-o-user-group')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sort_order')
                    ->label('Sort')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->icon('heroicon-o-clock')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->indicator('Product'),

                TernaryFilter::make('is_enabled')
                    ->label('Active Status')
                    ->placeholder('All packages')
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only')
                    ->indicator('Active'),

                TernaryFilter::make('is_default')
                    ->label('Default Status')
                    ->placeholder('All packages')
                    ->trueLabel('Default only')
                    ->falseLabel('Non-default')
                    ->indicator('Default'),

                TernaryFilter::make('is_popular')
                    ->label('Popular Status')
                    ->placeholder('All packages')
                    ->trueLabel('Popular only')
                    ->falseLabel('Non-popular')
                    ->indicator('Popular'),

                TernaryFilter::make('is_private')
                    ->label('Package Type')
                    ->placeholder('All types')
                    ->trueLabel('Private packages')
                    ->falseLabel('Shared packages')
                    ->indicator('Type'),

                SelectFilter::make('details_count')
                    ->label('Variant Count')
                    ->options([
                        '0' => 'No variants',
                        '1-2' => '1-2 variants',
                        '3+' => '3+ variants',
                    ])
                    ->query(function ($query, $data) {
                        if ($data['value'] === '0') {
                            return $query->has('details', '=', 0);
                        } elseif ($data['value'] === '1-2') {
                            return $query->has('details', '>=', 1)->has('details', '<=', 2);
                        } elseif ($data['value'] === '3+') {
                            return $query->has('details', '>=', 3);
                        }
                        return $query;
                    })
                    ->indicator('Variants'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->iconButton()
                    ->tooltip('View package'),
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit package'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete package'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc')
            ->striped()
            ->poll('30s')
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
    }
}
