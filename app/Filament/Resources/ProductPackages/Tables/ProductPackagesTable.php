<?php

namespace App\Filament\Resources\ProductPackages\Tables;

use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;

class ProductPackagesTable
{
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                // 1. BadgeColumn diganti dengan TextColumn + ->badge()
                TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'patungan' => 'primary',
                        'private' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('seats')
                    ->label('Seats'),
                TextColumn::make('price_per_seat')
                    ->label('Rp/Seat')
                    ->numeric(), // Tambahkan numeric untuk format angka
                TextColumn::make('price_total')
                    ->label('Rp Total')
                    ->numeric(), // Tambahkan numeric untuk format angka
                IconColumn::make('is_default')
                    ->boolean(),
                IconColumn::make('is_enabled')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable() // Sebaiknya kolom tanggal bisa di-sort
                    ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan by default
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            // 2. bulkActions digabungkan ke sini dan dibungkus BulkActionGroup
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
