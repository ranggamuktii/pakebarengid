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
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductPackageDetail;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([

                Fieldset::make('Informasi Produk')
                    ->columns(2)
                    ->schema([
                        // === KOLOM KIRI: DETAILS ===
                        Fieldset::make('Details')
                            ->columns(1)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Netflix Premium')
                                    ->helperText('Nama lengkap dari produk yang ditawarkan'),

                                TextInput::make('tagline')
                                    ->label('Tagline')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Tonton sepuasnya tanpa batas!')
                                    ->helperText('Deskripsi singkat yang menarik perhatian'),

                                FileUpload::make('thumbnail')
                                    ->label('Thumbnail Produk')
                                    ->image()
                                    ->imagePreviewHeight('150')
                                    ->disk('public')
                                    ->directory('products')
                                    ->required()
                                    ->rules(['image', 'mimes:jpg,jpeg,png,webp,gif'])
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->helperText('Ukuran ideal 600x400px. Hanya file JPG, PNG, WebP, atau GIF.')
                                    ->columnSpanFull(),

                                FileUpload::make('photo')
                                    ->label('Foto Produk Utama')
                                    ->image()
                                    ->imagePreviewHeight('150')
                                    ->disk('public')
                                    ->directory('products')
                                    ->required()
                                    ->rules(['image', 'mimes:jpg,jpeg,png,webp,gif'])
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->helperText('Gambar utama produk yang ditampilkan ke pengunjung.')
                                    ->columnSpanFull(),
                            ])
                            ->columnSpan(1),

                        // === KOLOM KANAN: ADDITIONAL ===
                        Fieldset::make('Additional')
                            ->columns(1)
                            ->schema([
                                Textarea::make('about')
                                    ->label('Deskripsi Produk')
                                    ->required()
                                    ->rows(5)
                                    ->placeholder('Ceritakan tentang produk ini...')
                                    ->helperText('Berikan deskripsi yang informatif dan menarik'),

                                Repeater::make('keypoints')
                                    ->relationship('keypoints')
                                    ->label('Fitur Unggulan')
                                    ->schema([
                                        TextInput::make('name')->required()->label('Poin')->placeholder('Contoh: Tanpa Iklan'),
                                    ])
                                    ->addActionLabel('Tambah Poin')
                                    ->collapsed(),

                                Toggle::make('is_popular')
                                    ->label('Tandai sebagai Produk Populer')
                                    ->default(false)
                                    ->inline(false)
                                    ->helperText('Tampilkan di bagian populer halaman utama'),
                            ])
                            ->columnSpan(1),
                    ]),


                Fieldset::make('Paket Produk')
                    ->columnSpanFull()
                    ->schema([

                        Hidden::make('id')->dehydrated(false)->default(fn(?Model $record) => $record?->id),

                        Select::make('popular_detail_id')
                            ->label('Detail Populer (unik)')
                            ->columnSpanFull()
                            ->searchable()
                            ->preload()
                            ->helperText('Pilih tepat satu detail; akan mematikan popular pada detail lain.')
                            ->options(function ($get) {
                                $productId = (int) ($get('id') ?? 0);
                                if (!$productId) return [];
                                return ProductPackageDetail::with('package')
                                    ->whereHas('package', fn($q) => $q->where('product_id', $productId))
                                    ->orderBy('price')
                                    ->get()
                                    ->mapWithKeys(fn($d) => [
                                        $d->id => sprintf(
                                            '%s — %d %s — Rp %s',
                                            $d->package?->name ?? 'Paket',
                                            (int) $d->duration_value,
                                            strtolower($d->duration_unit),
                                            number_format((int) $d->price, 0, ',', '.')
                                        )
                                    ])->toArray();
                            })
                            // biarkan Filament binding langsung dari model:
                            ->default(fn(?Model $record) => $record?->popular_detail_id) // <- prefill saat edit
                            // opsional: auto-sync state ke DB begitu dipilih (jika mau tanpa klik Save)
                            ->live()
                            ->afterStateUpdated(function ($state, ?Model $record) {
                                if ($record && $state) {
                                    // simpan pilihan & jaga keunikan popular
                                    $record->update(['popular_detail_id' => (int) $state]);
                                    $record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
                                    \App\Models\ProductPackageDetail::whereKey((int)$state)->update(['is_popular' => true]);
                                }
                            }),


                        // === KOLOM KIRI: PAKET SHARING ===
                        Fieldset::make('Paket Sharing')
                            ->columns(1)
                            ->schema([
                                Repeater::make('packages')
                                    ->relationship('packages')
                                    ->label('Daftar Paket')
                                    ->addActionLabel('Tambah Paket Sharing')
                                    ->collapsed()
                                    ->minItems(1)
                                    ->columns(2)
                                    ->columnSpanFull()
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Paket')
                                            ->required()
                                            ->placeholder('Contoh: Paket Bulanan'),

                                        Toggle::make('is_enabled')
                                            ->label('Aktifkan Paket')
                                            ->default(true),

                                        Hidden::make('type')
                                            ->dehydrated()
                                            ->default(fn($get) => ((int)($get('seats') ?? 1) === 1) ? 'private' : 'patungan'),

                                        Hidden::make('is_private')
                                            ->dehydrated()
                                            ->default(fn($get) => (int)($get('seats') ?? 1) === 1),

                                        Repeater::make('details')
                                            ->relationship('details')
                                            ->label('Detail Durasi & Harga')
                                            ->addActionLabel('Tambah Detail Durasi')
                                            ->collapsed()
                                            ->minItems(1)
                                            ->columns(4)
                                            ->columnSpanFull()
                                            ->schema([
                                                TextInput::make('duration_value')->label('Durasi')->numeric()->minValue(1)->required(),

                                                Select::make('duration_unit')
                                                    ->label('Satuan')
                                                    ->required()
                                                    ->options([
                                                        'hour' => 'Jam',
                                                        'day' => 'Hari',
                                                        'week' => 'Minggu',
                                                        'month' => 'Bulan',
                                                        'cycle' => 'Siklus',
                                                        'lifetime' => 'Seumur Hidup',
                                                    ]),

                                                TextInput::make('price')->label('Harga')->numeric()->minValue(0)->required(),

                                                // Toggle::make('is_popular')->label('Populer')->default(false),

                                                Toggle::make('is_active')
                                                    ->label('Aktif')
                                                    ->default(true)
                                                    ->columnSpanFull(),
                                            ])

                                    ])
                                    ->columnSpanFull()
                                    ->rules([
                                        // pastikan tiap package punya minimal 1 detail valid
                                        fn() => function (string $attribute, $value, \Closure $fail) {
                                            if (!is_array($value) || !count($value)) return $fail('Minimal satu paket diperlukan.');
                                            foreach ($value as $i => $pkg) {
                                                if (empty($pkg['name'])) return $fail("Nama paket #" . ($i + 1) . " wajib diisi.");
                                                $details = $pkg['details'] ?? [];
                                                if (!is_array($details) || !count($details)) return $fail("Paket #" . ($i + 1) . " wajib memiliki minimal 1 detail.");
                                                foreach ($details as $j => $det) {
                                                    if (!(int)($det['duration_value'] ?? 0)) return $fail("Detail #" . ($j + 1) . " pada paket #" . ($i + 1) . " butuh durasi.");
                                                    if (empty($det['duration_unit'])) return $fail("Detail #" . ($j + 1) . " pada paket #" . ($i + 1) . " butuh satuan durasi.");
                                                    if (!is_numeric($det['price'] ?? null)) return $fail("Detail #" . ($j + 1) . " pada paket #" . ($i + 1) . " butuh harga.");
                                                }
                                            }
                                        },
                                    ]),
                            ])
                            ->columnSpan(1),

                        // === KOLOM KANAN: PAKET PATUNGAN ===
                        Fieldset::make('Paket Patungan')
                            ->columns(2)
                            ->schema([
                                TextInput::make('patungan_name')
                                    ->label('Nama Paket')
                                    ->default('Sharing Pakebareng')
                                    ->disabled(),

                                TextInput::make('patungan_price')
                                    ->label('Harga Total')
                                    ->numeric()
                                    ->minValue(0)
                                    ->live()
                                    ->required(fn($get) => (bool) $get('patungan_is_enabled'))
                                    ->afterStateUpdated(function (callable $get, callable $set) {
                                        $price  = (int) ($get('patungan_price') ?? 0);
                                        $seats  = max(1, (int) ($get('patungan_capacity') ?? 1));
                                        $set('patungan_price_per_person', (int) floor($price / $seats));
                                    }),

                                TextInput::make('patungan_capacity')
                                    ->label('Jumlah Orang')
                                    ->numeric()
                                    ->minValue(1)
                                    ->live()
                                    ->required(fn($get) => (bool) $get('patungan_is_enabled'))
                                    ->afterStateUpdated(function (callable $get, callable $set) {
                                        $price  = (int) ($get('patungan_price') ?? 0);
                                        $seats  = max(1, (int) ($get('patungan_capacity') ?? 1));
                                        $set('patungan_price_per_person', (int) floor($price / $seats));
                                    }),

                                TextInput::make('patungan_price_per_person')
                                    ->label('Harga per Orang')
                                    ->numeric()
                                    ->readOnly()
                                    ->minValue(0)
                                    ->dehydrated(false),

                                TextInput::make('patungan_duration_value')
                                    ->label('Durasi')
                                    ->numeric()
                                    ->minValue(1)
                                    ->required(fn($get) => (bool) $get('patungan_is_enabled')),

                                Select::make('patungan_duration_unit')
                                    ->label('Satuan Durasi')
                                    ->options([
                                        'hour' => 'Jam',
                                        'day' => 'Hari',
                                        'week' => 'Minggu',
                                        'month' => 'Bulan',
                                        'cycle' => 'Siklus',
                                        'lifetime' => 'Seumur Hidup',
                                    ])
                                    ->default('month')
                                    ->required(fn($get) => (bool) $get('patungan_is_enabled')),

                                Toggle::make('patungan_is_enabled')
                                    ->label('Aktifkan Paket Patungan')
                                    ->default(true)
                                    ->columnSpanFull(),

                                // Toggle::make('patungan_is_popular')
                                //     ->label('Tandai populer (unik)')
                                //     ->default(false)

                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
