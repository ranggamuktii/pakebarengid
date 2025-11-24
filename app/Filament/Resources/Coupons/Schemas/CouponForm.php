<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            // Section 1: Informasi Kupon
            Section::make('Informasi Kupon')
                ->description('Konfigurasi dasar kode dan nilai diskon.')
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->label('Kode Kupon')
                        ->required()
                        ->maxLength(50)
                        ->unique(ignoreRecord: true)
                        ->helperText('Case-insensitive, tanpa spasi.')
                        ->columnSpan(2),

                    Select::make('type')
                        ->label('Jenis Diskon')
                        ->options([
                            'percent' => 'Persentase (%)',
                            'fixed'   => 'Nominal (Rp)',
                        ])
                        ->required()
                        ->native(false)
                        ->live()
                        ->columnSpan(1),

                    TextInput::make('value')
                        ->label('Nilai Diskon')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(fn($get) => $get('type') === 'percent' ? 100 : 10000000)
                        ->required()
                        ->helperText(fn($get) => $get('type') === 'percent' ? 'Masukkan 1–100.' : 'Masukkan nominal dalam Rupiah.')
                        ->columnSpan(1),
                ]),

            // Section 2: Periode & Status
            Section::make('Periode & Status')
                ->description('Tentukan masa berlaku dan aktifkan/nonaktifkan kupon.')
                ->columns(2)
                ->schema([
                    DateTimePicker::make('starts_at')
                        ->label('Mulai Berlaku')
                        ->seconds(false)
                        ->helperText('Kosongkan jika berlaku segera.')
                        ->live()
                        ->columnSpan(1),

                    DateTimePicker::make('ends_at')
                        ->label('Berakhir')
                        ->seconds(false)
                        ->helperText('Kosongkan jika tidak ada batas waktu.')
                        ->live()
                        ->columnSpan(1),

                    Toggle::make('is_active')
                        ->label('Aktifkan Kupon')
                        ->helperText('Toggle ini untuk mengaktifkan atau menonaktifkan kupon.')
                        ->default(true)
                        ->live()
                        ->columnSpan(1),

                    Placeholder::make('status_info')
                        ->label('Status Kupon')
                        ->content(function ($get, $record) {
                            $isActive = (bool) $get('is_active');
                            $starts = $get('starts_at');
                            $ends = $get('ends_at');
                            $now = now();

                            if (!$isActive) {
                                return '🔴 Tidak Aktif';
                            }

                            $hasStarted = !$starts || $now->gte($starts);
                            $hasExpired = $ends && $now->gt($ends);

                            if ($hasExpired) {
                                return '🔴 Kedaluwarsa';
                            }
                            if (!$hasStarted) {
                                return '🟡 Belum Berlaku';
                            }
                            return '🟢 Aktif & Berlaku';
                        })
                        ->columnSpan(1),
                ]),

            // Section 3: Syarat & Batasan Penggunaan
            Section::make('Syarat & Batasan Penggunaan')
                ->description('Tentukan syarat minimal dan batas pemakaian kupon.')
                ->columns(3)
                ->schema([
                    TextInput::make('min_amount')
                        ->label('Minimal Subtotal (Rp)')
                        ->numeric()
                        ->default(0)
                        ->helperText('0 = tidak ada syarat minimal.')
                        ->columnSpan(1),

                    TextInput::make('max_uses')
                        ->label('Batas Total Penggunaan')
                        ->numeric()
                        ->nullable()
                        ->helperText('Kosongkan = tanpa batas.')
                        ->columnSpan(1),

                    TextInput::make('max_uses_per_user')
                        ->label('Batas per Pengguna')
                        ->numeric()
                        ->nullable()
                        ->helperText('Kosongkan = tanpa batas per user.')
                        ->columnSpan(1),
                ]),

            // Section 4: Target Produk
            Section::make('Target Produk')
                ->description('Tentukan cakupan produk yang dapat menggunakan kupon ini.')
                ->schema([
                    Toggle::make('is_global')
                        ->label('Berlaku untuk Semua Produk')
                        ->helperText('Jika diaktifkan, kupon dapat digunakan di semua produk.')
                        ->default(true)
                        ->live()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $set('products', []);
                            }
                        }),

                    Select::make('products')
                        ->label('Pilih Produk Spesifik')
                        ->relationship('products', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->required(fn($get) => ! $get('is_global'))
                        ->helperText('Pilih minimal satu produk jika kupon tidak global.')
                        ->visible(fn($get) => ! $get('is_global')),
                ]),

            // Section 5: Fitur Promo Navbar
            Section::make('Fitur Promo Navbar')
                ->description('Tampilkan kupon sebagai banner promo di navbar (opsional).')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Toggle::make('is_featured')
                        ->label('Tampilkan di Navbar sebagai Promo Unggulan')
                        ->default(false)
                        ->live(),

                    TextInput::make('feature_badge')
                        ->label('Teks Badge Promo')
                        ->maxLength(30)
                        ->placeholder('HOT PROMO')
                        ->helperText('Badge kecil yang ditampilkan di promo banner.')
                        ->visible(fn($get) => (bool) $get('is_featured')),
                ]),
        ]);
    }
}
