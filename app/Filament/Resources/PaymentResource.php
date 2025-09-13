<?php


namespace App\Filament\Resources;


use App\Enums\PaymentStatus;
use App\Models\Payment;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\PaymentResource\Pages;


class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';


    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('product_subscription_id')->label('Product Sub'),
                TextColumn::make('amount')->money('idr', true)->sortable(),
                TextColumn::make('status')->badge()->colors([
                    'primary' => fn($state) => $state === PaymentStatus::PENDING,
                    'success' => fn($state) => $state === PaymentStatus::PAID,
                    'danger' => fn($state) => in_array($state, [PaymentStatus::FAILED, PaymentStatus::EXPIRED]),
                ]),
                TextColumn::make('external_ref')->label('Gateway Ref')->wrap(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([]);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'view'  => Pages\ViewPayment::route('/{record}'),
        ];
    }
}
