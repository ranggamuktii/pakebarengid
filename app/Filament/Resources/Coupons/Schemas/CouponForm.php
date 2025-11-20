<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Coupon Info')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('code')
                            ->label('Kode Kupon')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->helperText('Case-insensitive, tanpa spasi.'),
                        Select::make('type')
                            ->options([
                                'percent' => 'Percent',
                                'fixed'   => 'Fixed (Rp)',
                            ])
                            ->required()
                            ->native(false),
                    ]),
                    Grid::make(3)->schema([
                        TextInput::make('value')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10000000)
                            ->required()
                            ->helperText('Percent 1–100, fixed dalam rupiah.'),
                        TextInput::make('min_amount')
                            ->label('Minimal Subtotal (Rp)')
                            ->numeric()
                            ->default(0),
                        Select::make('product_id')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Khusus Produk (opsional)'),
                    ]),
                ]),

            Section::make('Limits & Targeting')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('max_uses')
                            ->numeric()
                            ->label('Batas Total (opsional)')
                            ->nullable(),
                        TextInput::make('max_uses_per_user')
                            ->numeric()
                            ->label('Batas per Pengguna (opsional)')
                            ->nullable(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),
                    Grid::make(2)->schema([
                        Toggle::make('only_sharing')->label('Hanya Paket Patungan'),
                        Toggle::make('only_private')->label('Hanya Paket Private'),
                    ]),
                    Grid::make(2)->schema([
                        DateTimePicker::make('starts_at')
                            ->label('Mulai Berlaku')
                            ->seconds(false),
                        DateTimePicker::make('ends_at')
                            ->label('Berakhir')
                            ->seconds(false),
                    ]),
                ]),
        ]);
    }
}
