<?php

namespace App\Filament\Resources\ProductPackages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;

class ProductPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Fieldset::make('Informasi Paket Produk')
                    ->schema([
                        Select::make('product_id')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->required(),

                        TextInput::make('name')
                            ->required(),

                        Select::make('type')
                            ->options([
                                'patungan' => 'Patungan',
                                'private' => 'Private',
                            ])
                            ->required()
                            ->live(),

                        Toggle::make('is_enabled')
                            ->label('Aktifkan Paket')
                            ->default(true),

                        Toggle::make('is_default')
                            ->label('Jadikan Default')
                            ->default(false)
                            ->helperText('Hanya boleh ada satu paket default per produk.'),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                    ]),

                Fieldset::make('Detail Harga & Durasi')
                    ->schema([
                        TextInput::make('seats')
                            ->label('Jumlah Kursi')
                            ->numeric()
                            ->minValue(1)
                            ->visible(fn($get) => $get('type') === 'patungan'),

                        TextInput::make('price_per_seat')
                            ->label('Harga per Kursi')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->visible(fn($get) => $get('type') === 'patungan'),

                        TextInput::make('price_total')
                            ->label('Harga Total')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->visible(fn($get) => $get('type') === 'private'),

                        TextInput::make('duration_value')
                            ->label('Nilai Durasi')
                            ->numeric()
                            ->minValue(1)
                            ->required(),

                        Select::make('duration_unit')
                            ->label('Satuan Durasi')
                            ->required()
                            ->options([
                                'hour' => 'Jam',
                                'day' => 'Hari',
                                'week' => 'Minggu',
                                'month' => 'Bulan',
                                'cycle' => 'Siklus',
                                'lifetime' => 'Selamanya'
                            ]),
                    ]),
            ]);
    }
}
