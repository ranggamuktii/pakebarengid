<?php

namespace App\Filament\Resources\ProductSubscriptions\Tables;

use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ViewAction;
use App\Models\ProductSubscription;


class ProductSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('product.photo')
                    ->disk('public')
                    ->label('Photo'),

                TextColumn::make('name')
                    ->label('Customer')
                    ->searchable(),

                TextColumn::make('booking_trx_id')
                    ->label('Kode')
                    ->searchable(),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'bank_transfer' => 'Bank Transfer',
                            'ewallet' => 'E-Wallet',
                            'qris' => 'QRIS',
                            'cash' => 'Cash',
                            default => $state,
                        };
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('issuer')
                    ->label('Issuer')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'dana' => 'DANA',
                            'gopay' => 'GoPay',
                            'ovo' => 'OVO',
                            'shopeepay' => 'ShopeePay',
                            'linkaja' => 'LinkAja',
                            'other' => 'Lainnya',
                            default => $state,
                        };
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_paid')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->label('Terverifikasi'),

                TextColumn::make('paid_at')
                    ->label('Dibayar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_sent_to_customer')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-paper-airplane')
                    ->falseIcon('heroicon-o-clock')
                    ->label('Status Kirim')
                    ->action(function (ProductSubscription $record) {
                        $record->is_sent_to_customer = ! $record->is_sent_to_customer;
                        $record->save();
                    }),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name'),
                TrashedFilter::make(),
            ])
            ->recordActions(actions: [
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
