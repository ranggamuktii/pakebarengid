<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Fieldset::make('Details')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('tagline')
                            ->required()
                            ->maxLength(255),

                        FileUpload::make('thumbnail')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->required()
                            ->rules(['image', 'mimes:jpg,jpeg,png,webp,gif'])
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']),

                        FileUpload::make('photo')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->required()
                            ->rules(['image', 'mimes:jpg,jpeg,png,webp,gif'])
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']),
                    ]),

                Fieldset::make('Additional')
                    ->schema([
                        Textarea::make('about')
                            ->required(),

                        Repeater::make('keypoints')
                            ->relationship('keypoints')
                            ->schema([
                                TextInput::make('name')->required(),
                            ]),

                        Toggle::make('is_popular')
                            ->label('Popular')
                            ->default(false)
                            ->required(),
                    ]),

                Fieldset::make('Paket Produk')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('packages')
                            ->relationship('packages')
                            ->label('Daftar Paket')
                            ->minItems(1)
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Paket')
                                    ->required(),


                                Toggle::make('is_enabled')
                                    ->label('Aktif')
                                    ->default(true),

                                Toggle::make('is_popular')
                                    ->label('Popular')
                                    ->default(false),


                                Repeater::make('details')
                                    ->relationship('details')
                                    ->label('Detail Paket & Harga')
                                    ->minItems(1)
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('duration_value')
                                            ->label('Durasi')
                                            ->numeric()->minValue(1)
                                            ->required(),

                                        Select::make('duration_unit')
                                            ->label('Satuan')
                                            ->required()
                                            ->options([
                                                'hour' => 'Hour',
                                                'day' => 'Day',
                                                'week' => 'Week',
                                                'month' => 'Month',
                                                'cycle' => 'Cycle',
                                                'lifetime' => 'Lifetime',
                                            ]),

                                        TextInput::make('price')
                                            ->label(fn($get) => $get('../../type') === 'patungan'
                                                ? 'Harga per Orang' : 'Harga (Total)')
                                            ->numeric()->minValue(0)
                                            ->required(),

                                        Toggle::make('is_active')
                                            ->label('Aktif')
                                            ->default(true)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->rules([
                                fn() => function (string $attribute, $value, \Closure $fail) {
                                    foreach ((array) $value as $row) {
                                        if (($row['type'] ?? null) === 'patungan') {
                                            $seats = (int) ($row['seats'] ?? 0);
                                            if ($seats < 2) {
                                                $fail('Kapasitas paket patungan minimal 2.');
                                            }
                                        }
                                    }
                                },
                            ]),
                    ]),


            ]);
    }
}
