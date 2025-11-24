<?php

namespace App\Filament\Resources\Coupons\Tables;

use App\Models\Coupon;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->withCount('products'))
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Kupon')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->state(function (Coupon $record) {
                        if (!$record->is_active) {
                            return 'Tidak Aktif';
                        }
                        if ($record->hasExpired()) {
                            return 'Kedaluwarsa';
                        }
                        if ($record->starts_at && now()->lt($record->starts_at)) {
                            return 'Belum Berlaku';
                        }
                        return 'Aktif';
                    })
                    ->colors([
                        'danger' => fn($state) => in_array($state, ['Tidak Aktif', 'Kedaluwarsa']),
                        'warning' => 'Belum Berlaku',
                        'success' => 'Aktif',
                    ])
                    ->sortable(query: fn($query, $direction) => $query->orderBy('is_active', $direction)->orderBy('ends_at', $direction)),
                BadgeColumn::make('type')
                    ->label('Tipe')
                    ->formatStateUsing(fn($state) => $state === 'percent' ? 'Persentase' : 'Nominal')
                    ->colors([
                        'primary' => 'percent',
                        'success' => 'fixed',
                    ])
                    ->sortable(),
                TextColumn::make('value')
                    ->label('Nilai')
                    ->formatStateUsing(fn(Coupon $record) => $record->type === 'percent' ? $record->value . '%' : 'Rp ' . number_format($record->value, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('scope')
                    ->label('Cakupan')
                    ->badge()
                    ->color('info')
                    ->state(fn(Coupon $record) => $record->is_global ? 'Semua Produk' : ($record->products_count ?? 0) . ' Produk')
                    ->toggleable(),
                TextColumn::make('usage_count')
                    ->label('Digunakan')
                    ->formatStateUsing(fn(Coupon $record) => $record->max_uses ? $record->usage_count . ' / ' . $record->max_uses : $record->usage_count)
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label('Promo')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('starts_at')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ends_at')
                    ->label('Berakhir')
                    ->dateTime('d M Y H:i')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif & Berlaku',
                        'expired' => 'Kedaluwarsa',
                        'inactive' => 'Tidak Aktif',
                    ])
                    ->query(function ($query, $state) {
                        if ($state['value'] === 'active') {
                            return $query->where('is_active', true)
                                ->where(function ($q) {
                                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
                                })
                                ->where(function ($q) {
                                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                                });
                        }
                        if ($state['value'] === 'expired') {
                            return $query->where('ends_at', '<', now());
                        }
                        if ($state['value'] === 'inactive') {
                            return $query->where('is_active', false);
                        }
                    }),
                TernaryFilter::make('is_global')
                    ->label('Cakupan')
                    ->placeholder('Semua')
                    ->trueLabel('Global')
                    ->falseLabel('Per Produk'),
                TernaryFilter::make('is_featured')
                    ->label('Promo Navbar')
                    ->placeholder('Semua')
                    ->trueLabel('Ya')
                    ->falseLabel('Tidak'),
            ])
            ->defaultSort('updated_at', 'desc')
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}
