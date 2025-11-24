<?php

namespace App\Filament\Resources\ProductSubscriptions\Schemas;

use App\Models\Product;
use App\Models\ProductPackageDetail;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\FileUpload;

class ProductSubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Product and Price')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('product_id')
                                        ->relationship('product', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(function ($state, callable $set) {

                                            $product = Product::find($state);
                                            $price = $product ? $product->price_per_person : 0;
                                            $set('price', $price);

                                            // Jika ada detail paket terkait subscription ini, gunakan durasi dari sana,
                                            // kalau tidak fallback ke durasi produk lama.
                                            $duration = null;

                                            // Ambil durasi dari detail paket populer produk jika ada
                                            if ($product && $product->popularDetail) {
                                                $detail = $product->popularDetail;
                                                if ($detail && $detail->duration_value) {
                                                    $duration = $detail->duration_value;
                                                }
                                            }

                                            if ($duration === null && $product) {
                                                $duration = $product->duration;
                                            }

                                            if ($duration !== null) {
                                                $set('duration', $duration);
                                            }

                                            $totalAmount = $price;
                                            $set('total_amount', number_format($totalAmount, 0, '', ''));
                                        })
                                        ->afterStateHydrated(function (callable $get, callable $set, $state) {
                                            $productId = $state;
                                            if ($productId) {
                                                $product = Product::find($productId);
                                                $price = $product ? $product->price : 0;
                                                $set('price', $price);
                                            }
                                        }),

                                    TextInput::make('total_amount')
                                        ->required()
                                        ->readOnly()
                                        ->numeric()
                                        ->prefix('IDR'),

                                    TextInput::make('duration')
                                        ->required()
                                        ->label(function (callable $get) {
                                            $productId = $get('product_id');
                                            if (! $productId) {
                                                return 'Durasi';
                                            }

                                            // Ambil satuan dari product_package_details jika ada,
                                            // fallback ke unit package produk.
                                            $unit = null;

                                            // Utamakan unit dari detail paket populer jika ada
                                            $product = \App\Models\Product::with(['packages', 'popularDetail'])->find($productId);

                                            if ($product && $product->popularDetail) {
                                                $unit = $product->popularDetail->duration_unit;
                                            }

                                            // Fallback ke unit di package jika belum ada
                                            if (! $unit && $product && $product->packages->isNotEmpty()) {
                                                $package = $product->packages->firstWhere('is_default', true) ?? $product->packages->first();
                                                $unit = $package?->duration_unit;
                                            }

                                            return match ($unit) {
                                                'day', 'days' => 'Durasi (hari)',
                                                'week', 'weeks' => 'Durasi (minggu)',
                                                'month', 'months' => 'Durasi (bulan)',
                                                default => 'Durasi',
                                            };
                                        })
                                        ->numeric()
                                        ->minValue(1),
                                ])
                        ]),
                    Step::make('Customer Information')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('phone')
                                        ->required()
                                        ->tel()
                                        ->maxLength(255),

                                    TextInput::make('email')
                                        ->required()
                                        ->maxLength(255),
                                ]),
                        ]),

                    Step::make('Payment & Status')
                        ->schema([
                            TextInput::make('booking_trx_id')
                                ->label('Kode Transaksi')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('payment_method')
                                ->label('Metode Pembayaran')
                                ->disabled(),

                            TextInput::make('issuer')
                                ->label('Issuer (Dana/Gopay/OVO, dll)')
                                ->disabled(),

                            ToggleButtons::make('is_paid')
                                ->label('Status Pembayaran')
                                ->boolean()
                                ->grouped()
                                ->icons([
                                    true => 'heroicon-o-check-circle',
                                    false => 'heroicon-o-clock',
                                ])
                                ->required(),

                            \Filament\Forms\Components\DateTimePicker::make('paid_at')
                                ->label('Dibayar Tanggal')
                                ->seconds(false)
                                ->native(false)
                                ->withoutSeconds(),

                        ]),
                ])
                    ->columnSpan('full')
                    ->columns(1)
                    ->skippable()

            ]);
    }
}
