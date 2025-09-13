<?php

namespace App\Filament\Resources\SubscriptionGroups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class SubscriptionGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('product.photo')
                    ->disk('public')
                    ->label('Photo'),

                TextColumn::make('productSubscription.booking_trx_id')
                    ->label('Booking ID')
                    ->searchable(),

                TextColumn::make('id')
                    ->label('Group ID')
                    ->searchable(),

                TextColumn::make('participant_count'),

                TextColumn::make('max_capacity'),

                // Boolean Icon Column to indicate if the group is full
                IconColumn::make('is_full')
                    ->label('Full')
                    ->boolean()
                    ->getStateUsing(fn($record) => $record->participant_count >= $record->max_capacity)
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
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
