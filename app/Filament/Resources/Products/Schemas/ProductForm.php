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
use Filament\Schemas\Components\Section;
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

                Section::make('Product Information')
                    ->description('Basic product details and media')
                    ->icon('heroicon-o-cube')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        // === KOLOM KIRI: DETAILS ===
                        Fieldset::make('Details')
                            ->columns(1)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Product Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g., Netflix Premium')
                                    ->prefixIcon('heroicon-o-cube')
                                    ->helperText('Full name of the product'),

                                TextInput::make('slug')
                                    ->label('Slug (URL)')
                                    ->maxLength(255)
                                    ->placeholder('auto-generated from name')
                                    ->prefixIcon('heroicon-o-link')
                                    ->helperText('Leave blank for auto-generation')
                                    ->disabled(),

                                TextInput::make('tagline')
                                    ->label('Tagline')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g., Watch unlimited content!')
                                    ->prefixIcon('heroicon-o-sparkles')
                                    ->helperText('Short catchy description'),

                                FileUpload::make('thumbnail')
                                    ->label('Thumbnail')
                                    ->image()
                                    ->imageEditor()
                                    ->imagePreviewHeight('150')
                                    ->disk('public')
                                    ->directory('products')
                                    ->required()
                                    ->maxSize(2048)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->helperText('Recommended: 600x400px. Max 2MB.')
                                    ->columnSpanFull(),

                                FileUpload::make('photo')
                                    ->label('Main Photo')
                                    ->image()
                                    ->imageEditor()
                                    ->imagePreviewHeight('150')
                                    ->disk('public')
                                    ->directory('products')
                                    ->required()
                                    ->maxSize(2048)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->helperText('Main product image displayed to visitors.')
                                    ->columnSpanFull(),
                            ])
                            ->columnSpan(1),

                        // === KOLOM KANAN: ADDITIONAL ===
                        Fieldset::make('Additional')
                            ->columns(1)
                            ->schema([
                                Textarea::make('about')
                                    ->label('Description')
                                    ->required()
                                    ->rows(5)
                                    ->placeholder('Tell about this product...')
                                    ->helperText('Provide informative and attractive description'),

                                Repeater::make('keypoints')
                                    ->relationship('keypoints')
                                    ->label('Key Features')
                                    ->schema([
                                        TextInput::make('name')
                                            ->required()
                                            ->label('Feature')
                                            ->placeholder('e.g., No Ads')
                                            ->prefixIcon('heroicon-o-check-circle'),
                                    ])
                                    ->addActionLabel('Add Feature')
                                    ->collapsed()
                                    ->defaultItems(0),

                                Toggle::make('is_popular')
                                    ->label('Mark as Popular Product')
                                    ->default(false)
                                    ->inline(false)
                                    ->onIcon('heroicon-o-star')
                                    ->offIcon('heroicon-o-star')
                                    ->helperText('Display in popular section on homepage'),
                            ])
                            ->columnSpan(1),
                    ]),


                Section::make('Product Packages')
                    ->description('Configure pricing packages and durations')
                    ->icon('heroicon-o-rectangle-stack')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(1)
                    ->schema([

                        Hidden::make('id')->dehydrated(false)->default(fn(?Model $record) => $record?->id),

                        Select::make('popular_detail_id')
                            ->label('Popular Package Detail')
                            ->columnSpanFull()
                            ->searchable()
                            ->preload()
                            ->prefixIcon('heroicon-o-star')
                            ->helperText('Select one detail as popular; will disable others.')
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
                            ->default(fn(?Model $record) => $record?->popular_detail_id)
                            ->live()
                            ->afterStateUpdated(function ($state, ?Model $record) {
                                if ($record && $state) {
                                    $record->update(['popular_detail_id' => (int) $state]);
                                    $record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
                                    \App\Models\ProductPackageDetail::whereKey((int)$state)->update(['is_popular' => true]);
                                }
                            }),


                        Fieldset::make('Package List')
                            ->columns(1)
                            ->schema([
                                Repeater::make('packages')
                                    ->relationship('packages')
                                    ->label('Product Packages')
                                    ->addActionLabel('Add Package')
                                    ->collapsed()
                                    ->minItems(1)
                                    ->columns(2)
                                    ->columnSpanFull()
                                    ->itemLabel(fn($state) => $state['name'] ?? 'New Package')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Package Name')
                                            ->required()
                                            ->placeholder('e.g., Monthly Package')
                                            ->prefixIcon('heroicon-o-tag')
                                            ->live(onBlur: true),

                                        Toggle::make('is_enabled')
                                            ->label('Enable Package')
                                            ->default(true)
                                            ->onIcon('heroicon-o-check-circle')
                                            ->offIcon('heroicon-o-x-circle'),

                                        Hidden::make('type')
                                            ->dehydrated()
                                            ->default('private'),

                                        Hidden::make('is_private')
                                            ->dehydrated()
                                            ->default(fn($get) => (int)($get('seats') ?? 1) === 1),

                                        Repeater::make('details')
                                            ->relationship('details')
                                            ->label('Duration & Price Details')
                                            ->addActionLabel('Add Duration Detail')
                                            ->collapsed()
                                            ->minItems(1)
                                            ->columns(4)
                                            ->columnSpanFull()
                                            ->itemLabel(
                                                fn($state) =>
                                                isset($state['duration_value'], $state['price'])
                                                    ? $state['duration_value'] . ' ' . ($state['duration_unit'] ?? '') . ' - Rp ' . number_format($state['price'], 0, ',', '.')
                                                    : 'New Detail'
                                            )
                                            ->schema([
                                                TextInput::make('duration_value')
                                                    ->label('Duration')
                                                    ->numeric()
                                                    ->minValue(1)
                                                    ->required()
                                                    ->placeholder('e.g., 30')
                                                    ->prefixIcon('heroicon-o-clock')
                                                    ->live(onBlur: true),

                                                Select::make('duration_unit')
                                                    ->label('Unit')
                                                    ->required()
                                                    ->native(false)
                                                    ->options([
                                                        'hour' => 'Hours',
                                                        'day' => 'Days',
                                                        'week' => 'Weeks',
                                                        'month' => 'Months',
                                                        'cycle' => 'Cycles',
                                                        'lifetime' => 'Lifetime',
                                                    ])
                                                    ->default('month')
                                                    ->live(onBlur: true),

                                                TextInput::make('price')
                                                    ->label('Price (IDR)')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->required()
                                                    ->placeholder('e.g., 50000')
                                                    ->prefixIcon('heroicon-o-banknotes')
                                                    ->live(onBlur: true),

                                                Toggle::make('is_active')
                                                    ->label('Active')
                                                    ->default(true)
                                                    ->columnSpanFull()
                                                    ->onIcon('heroicon-o-check-badge')
                                                    ->offIcon('heroicon-o-x-circle'),
                                            ])

                                    ])
                                    ->columnSpanFull()
                                    ->rules([
                                        fn() => function (string $attribute, $value, \Closure $fail) {
                                            if (!is_array($value) || !count($value)) return $fail('At least one package is required.');
                                            foreach ($value as $i => $pkg) {
                                                if (empty($pkg['name'])) return $fail("Package name #" . ($i + 1) . " is required.");
                                                $details = $pkg['details'] ?? [];
                                                if (!is_array($details) || !count($details)) return $fail("Package #" . ($i + 1) . " must have at least 1 detail.");
                                                foreach ($details as $j => $det) {
                                                    if (!(int)($det['duration_value'] ?? 0)) return $fail("Detail #" . ($j + 1) . " in package #" . ($i + 1) . " needs duration.");
                                                    if (empty($det['duration_unit'])) return $fail("Detail #" . ($j + 1) . " in package #" . ($i + 1) . " needs duration unit.");
                                                    if (!is_numeric($det['price'] ?? null)) return $fail("Detail #" . ($j + 1) . " in package #" . ($i + 1) . " needs price.");
                                                }
                                            }
                                        },
                                    ]),
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
