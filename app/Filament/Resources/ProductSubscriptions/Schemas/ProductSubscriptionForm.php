<?php

namespace App\Filament\Resources\ProductSubscriptions\Schemas;

use App\Models\Product;
use App\Models\ProductPackageDetail;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Placeholder;

class ProductSubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('📦 Product Information')
                    ->description('Select product and configure subscription details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('product_id')
                                    ->label('Product')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $product = Product::find($state);

                                        if (!$product) return;

                                        // Set price
                                        $price = $product->price_per_person ?? $product->price ?? 0;
                                        $set('price', $price);

                                        // Set duration
                                        $duration = null;
                                        $durationUnit = 'day';

                                        if ($product->popularDetail) {
                                            $duration = $product->popularDetail->duration_value;
                                            $durationUnit = $product->popularDetail->duration_unit ?? 'day';
                                        } elseif ($product->duration) {
                                            $duration = $product->duration;
                                        }

                                        if ($duration !== null) {
                                            $set('duration', $duration);
                                            $set('duration_unit', $durationUnit);
                                        }

                                        // Calculate total
                                        $totalAmount = $price * ($duration ?? 1);
                                        $set('total_amount', $totalAmount);
                                    })
                                    ->columnSpan(2),

                                TextInput::make('duration')
                                    ->label(function (callable $get) {
                                        $unit = $get('duration_unit') ?? 'day';

                                        return match ($unit) {
                                            'day' => 'Duration (days)',
                                            'week' => 'Duration (weeks)',
                                            'month' => 'Duration (months)',
                                            'year' => 'Duration (years)',
                                            default => 'Duration (days)'
                                        };
                                    })
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $price = $get('price') ?? 0;
                                        $duration = $state ?? 1;
                                        $set('total_amount', $price * $duration);
                                    })
                                    ->columnSpan(1),

                                TextInput::make('total_amount')
                                    ->label('Total Amount')
                                    ->required()
                                    ->numeric()
                                    ->prefix('IDR')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->collapsible()
                    ->columnSpan('full'),

                Section::make('👤 Customer Information')
                    ->description('Customer contact details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Full Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter customer name')
                                    ->columnSpan(1),

                                TextInput::make('phone')
                                    ->label('Phone Number')
                                    ->required()
                                    ->tel()
                                    ->maxLength(255)
                                    ->placeholder('08123456789')
                                    ->columnSpan(1),

                                TextInput::make('email')
                                    ->label('Email Address')
                                    ->required()
                                    ->email()
                                    ->maxLength(255)
                                    ->placeholder('customer@example.com')
                                    ->columnSpan(2),
                            ]),
                    ])
                    ->collapsible()
                    ->columnSpan('full'),

                Section::make('💳 Payment & Transaction')
                    ->description('Payment details and transaction status')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('booking_trx_id')
                                    ->label('Transaction ID')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Auto-generated')
                                    ->columnSpan(3),

                                TextInput::make('payment_method')
                                    ->label('Payment Method')
                                    ->placeholder('QRIS, Transfer, etc.')
                                    ->columnSpan(1),

                                TextInput::make('issuer')
                                    ->label('Payment Issuer')
                                    ->placeholder('GoPay, Dana, OVO, etc.')
                                    ->columnSpan(1),

                                ToggleButtons::make('is_paid')
                                    ->label('Payment Status')
                                    ->boolean()
                                    ->grouped()
                                    ->icons([
                                        true => 'heroicon-o-check-circle',
                                        false => 'heroicon-o-clock',
                                    ])
                                    ->colors([
                                        true => 'success',
                                        false => 'warning',
                                    ])
                                    ->required()
                                    ->columnSpan(1),

                                DateTimePicker::make('paid_at')
                                    ->label('Paid At')
                                    ->seconds(false)
                                    ->native(false)
                                    ->placeholder('Payment date & time')
                                    ->columnSpan(1),

                                DateTimePicker::make('qris_expires_at')
                                    ->label('QRIS Expires At')
                                    ->seconds(false)
                                    ->native(false)
                                    ->placeholder('QRIS expiration time')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->collapsible()
                    ->columnSpan('full'),

                Section::make('🚚 Delivery Status')
                    ->description('Account delivery information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('sent_status')
                                    ->label('Delivery Status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'sent' => 'Sent',
                                    ])
                                    ->default('pending')
                                    ->required()
                                    ->columnSpan(1),

                                DateTimePicker::make('sent_at')
                                    ->label('Sent At')
                                    ->seconds(false)
                                    ->native(false)
                                    ->placeholder('Delivery date & time')
                                    ->columnSpan(1),

                                Textarea::make('proof_of_payment')
                                    ->label('Proof of Payment URL')
                                    ->placeholder('Image URL or path')
                                    ->rows(2)
                                    ->columnSpan(2),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed()
                    ->columnSpan('full'),
            ]);
    }
}
