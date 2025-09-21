<?php

namespace App\Filament\Resources\ProductPackages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Forms\Components\Repeater;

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

                        Toggle::make('is_enabled')->default(true),
                        Toggle::make('is_default')->default(false)
                            ->helperText('Satu default per produk'),
                        Toggle::make('is_popular')->default(false),
                    ]),

                Repeater::make('details')
                    ->relationship('details')
                    ->minItems(1)
                    ->schema([
                        // TextInput::make('seats')
                        //     ->label('Jumlah Kursi')
                        //     ->numeric()
                        //     ->minValue(1)
                        //     ->visible(fn($get) => $get('type') === 'patungan'),

                        // TextInput::make('price_per_seat')
                        //     ->label('Harga per Kursi')
                        //     ->numeric()
                        //     ->minValue(0)
                        //     ->prefix('Rp')
                        //     ->visible(fn($get) => $get('type') === 'patungan'),

                        // TextInput::make('price_total')
                        //     ->label('Harga Total')
                        //     ->numeric()
                        //     ->minValue(0)
                        //     ->prefix('Rp')
                        //     ->visible(fn($get) => $get('type') === 'private'),

                        // TextInput::make('duration_value')
                        //     ->label('Nilai Durasi')
                        //     ->numeric()
                        //     ->minValue(1)
                        //     ->required(),

                        // Select::make('duration_unit')
                        //     ->label('Satuan Durasi')
                        //     ->required()
                        //     ->options([
                        //         'hour' => 'Jam',
                        //         'day' => 'Hari',
                        //         'week' => 'Minggu',
                        //         'month' => 'Bulan',
                        //         'cycle' => 'Siklus',
                        //         'lifetime' => 'Selamanya'

                        TextInput::make('duration_value')->numeric()->minValue(1)->required(),
                        Select::make('duration_unit')->required()
                            ->options(['hour' => 'Hour', 'day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'cycle' => 'Cycle', 'lifetime' => 'Lifetime']),
                        TextInput::make('price')->numeric()->minValue(0)->required(),
                        Toggle::make('is_active')->default(true),
                    ]),

                Fieldset::make('Advanced')
                    ->schema([
                        Toggle::make('is_private')
                            ->helperText('Tandai sebagai paket Private. (Default false)'),
                        TextInput::make('seats')->numeric()->minValue(1)
                            ->helperText('Opsional. Patungan pakai PRODUCT.capacity, Private default 1.'),
                        TextInput::make('sort_order')->numeric()->default(0)
                    ]),
            ]);
    }
}
