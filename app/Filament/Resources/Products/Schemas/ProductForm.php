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
use Filament\Forms\Components\Hidden;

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
                            // UBAH INI: Beri lebih banyak kolom pada Repeater induk, misal 6
                            ->columns(6)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Paket')
                                    ->required()
                                    ->columnspan(4)
                                    ->disabled(fn($get) => $get('enable_patungan') === true)
                                    ->afterStateHydrated(function (callable $get, callable $set) {
                                        if ($get('enable_patungan') === true) $set('name', 'Sharing Pakebareng');
                                    })
                                    ->afterStateUpdated(function (callable $get, callable $set) {
                                        if ($get('enable_patungan') === true) $set('name', 'Sharing Pakebareng');
                                    }),

                                Toggle::make('is_enabled')
                                    ->label('Aktif')
                                    ->default(true)
                                    // TAMBAHKAN INI: Atur agar field ini memakai 1 kolom
                                    ->columnSpan(1),

                                Toggle::make('enable_patungan')->label('Aktifkan Paket Patungan')->default(false)->columnSpan(1)->live(),

                                // FIELD LEGACY (muncul hanya saat patungan ON)
                                TextInput::make('price_total')
                                    ->label('Price')
                                    ->numeric()->minValue(0)
                                    ->visible(fn($get) => $get('enable_patungan') === true)
                                    ->live()
                                    ->afterStateUpdated(function ($set, $state,  $get) {
                                        $seats = max(1, (int) ($get('seats') ?? 1));
                                        $set('price_per_seat', (int) floor(((int) $state) / $seats));
                                    }),

                                TextInput::make('seats')
                                    ->label('Capacity')
                                    ->numeric()->minValue(1)
                                    ->visible(fn($get) => $get('enable_patungan') === true)
                                    ->live()
                                    ->afterStateUpdated(function ($set, $state,  $get) {
                                        $price = (int) ($get('price_total') ?? 0);
                                        $seats = max(1, (int) $state);
                                        $set('price_per_seat', $seats > 0 ? (int) floor($price / $seats) : 0);
                                    })
                                    ->afterStateHydrated(function ($set, $state,  $get) {
                                        // default seats=1 jika kosong
                                        if (empty($state)) $set('seats', 1);
                                    }),

                                TextInput::make('price_per_seat')
                                    ->label('Price per person')
                                    ->numeric()->minValue(0)
                                    ->readOnly()
                                    ->visible(fn($get) => $get('enable_patungan') === true),

                                TextInput::make('duration_value')
                                    ->label('Duration')
                                    ->numeric()->minValue(1)
                                    ->visible(fn($get) => $get('enable_patungan') === true),

                                Select::make('duration_unit')
                                    ->label('Unit')
                                    ->options(['hour' => 'Hour', 'day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'cycle' => 'Cycle', 'lifetime' => 'Lifetime'])
                                    ->visible(fn($get) => $get('enable_patungan') === true),

                                // Simpan type/is_private otomatis (kompat DB & logic)
                                Hidden::make('type')
                                    ->dehydrated()
                                    ->default(fn($get) => $get('enable_patungan') ? 'patungan' : (((int)($get('seats') ?? 1) === 1) ? 'private' : 'patungan')),
                                Hidden::make('is_private')
                                    ->dehydrated()
                                    ->default(fn($get) => $get('enable_patungan') ? false : ((int)($get('seats') ?? 1) === 1)),


                                // Repeater 'details' sekarang akan span selebar 6 kolom
                                Repeater::make('details')
                                    ->relationship('details')
                                    ->label('Detail Paket & Harga')
                                    ->minItems(1)
                                    ->columns(4)
                                    ->columnSpanFull()
                                    ->schema([
                                        TextInput::make('duration_value')->label('Durasi')->numeric()->minValue(1)->required(),
                                        Select::make('duration_unit')->label('Satuan')->required()->options([
                                            'hour' => 'Hour',
                                            'day' => 'Day',
                                            'week' => 'Week',
                                            'month' => 'Month',
                                            'cycle' => 'Cycle',
                                            'lifetime' => 'Lifetime'
                                        ]),
                                        TextInput::make('price')->label('Harga')->numeric()->minValue(0)->required(),
                                        Toggle::make('is_popular')->label('Popular')->default(false), // <-- DIPINDAH KE DETAIL
                                        Toggle::make('is_active')->label('Aktif')->default(true)->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(), // <- Ini sekarang akan bekerja dengan benar
                            ])
                            ->columnSpanFull(), // Pastikan repeater 'packages' juga full span
                    ]),


            ]);
    }
}
