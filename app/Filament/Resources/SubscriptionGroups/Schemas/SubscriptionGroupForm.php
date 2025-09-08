<?php

namespace App\Filament\Resources\SubscriptionGroups\Schemas;

use App\Models\Product;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class SubscriptionGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $product = Product::find($state);
                        $max_capacity = $product ? $product->capacity : 0;

                        $set('max_capacity', $max_capacity);
                    })
                    ->afterStateHydrated(function (callable $get, callable $set, $state) {
                        $productId = $state;
                        if ($productId) {
                            $product = Product::find($productId);
                            $max_capacity = $product ? $product->capacity : 0;

                            $set('max_capacity', $max_capacity);
                        }
                    }),
                TextInput::make('max_capacity')
                    ->required()
                    ->label('Max capacity')
                    ->readOnly()
                    ->numeric()
                    ->prefix('People'),

                TextInput::make('participant_count')
                    ->required()
                    ->label('Total capacity')
                    ->numeric()
                    ->prefix('People'),

                Select::make('product_subscription_id')
                    ->relationship('productSubscription', 'booking_trx_id')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
