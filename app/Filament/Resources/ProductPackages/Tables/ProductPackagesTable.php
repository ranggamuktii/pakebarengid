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
                IconColumn::make('is_enabled')->boolean()->label('Aktif'),
                IconColumn::make('is_popular')->boolean()->label('Popular'),
                TextColumn::make('details_count')->counts('details')->label('Varian')->sortable(),
                TextColumn::make('updated_at')->dateTime(),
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
