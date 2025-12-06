<?php

namespace App\Filament\Resources\ProductPackages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;

class ProductPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Package Information')
                    ->description('Basic package details and product association')
                    ->icon('heroicon-o-tag')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->prefixIcon('heroicon-o-cube')
                            ->helperText('Select the product this package belongs to')
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Package Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Monthly Package')
                            ->prefixIcon('heroicon-o-tag')
                            ->helperText('Descriptive name for this package'),

                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->prefixIcon('heroicon-o-arrows-up-down')
                            ->helperText('Display order (lower = first)'),

                        Toggle::make('is_enabled')
                            ->label('Active')
                            ->default(true)
                            ->inline(false)
                            ->onIcon('heroicon-o-check-circle')
                            ->offIcon('heroicon-o-x-circle')
                            ->helperText('Enable this package for purchase'),

                        Toggle::make('is_default')
                            ->label('Default Package')
                            ->default(false)
                            ->inline(false)
                            ->onIcon('heroicon-o-star')
                            ->offIcon('heroicon-o-star')
                            ->helperText('One default per product (auto-selected)'),

                        Toggle::make('is_popular')
                            ->label('Popular Package')
                            ->default(false)
                            ->inline(false)
                            ->onIcon('heroicon-o-fire')
                            ->offIcon('heroicon-o-fire')
                            ->helperText('Highlight as popular choice'),

                        Toggle::make('is_private')
                            ->label('Private Package')
                            ->default(false)
                            ->inline(false)
                            ->onIcon('heroicon-o-lock-closed')
                            ->offIcon('heroicon-o-users')
                            ->helperText('Mark as private (default: shared)'),

                        TextInput::make('seats')
                            ->label('Number of Seats')
                            ->numeric()
                            ->minValue(1)
                            ->placeholder('Optional')
                            ->prefixIcon('heroicon-o-user-group')
                            ->helperText('For sharing: uses product capacity. Private: default 1'),
                    ]),

                Section::make('Price Variants')
                    ->description('Configure different durations and pricing options')
                    ->icon('heroicon-o-banknotes')
                    ->collapsible()
                    ->columns(1)
                    ->schema([
                        Repeater::make('details')
                            ->relationship('details')
                            ->label('Duration & Price Details')
                            ->addActionLabel('Add Variant')
                            ->minItems(1)
                            ->collapsed()
                            ->columns(4)
                            ->itemLabel(
                                fn($state) =>
                                isset($state['duration_value'], $state['price'])
                                    ? $state['duration_value'] . ' ' . ($state['duration_unit'] ?? '') . ' - Rp ' . number_format($state['price'], 0, ',', '.')
                                    : 'New Variant'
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
                                    ->onIcon('heroicon-o-check-badge')
                                    ->offIcon('heroicon-o-x-circle'),
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
