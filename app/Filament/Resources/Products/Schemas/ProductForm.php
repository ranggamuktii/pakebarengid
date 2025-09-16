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
                Fieldset::make('Paket Opsional')
                    ->columns(2)
                    ->schema([
                        Toggle::make('enable_patungan')->label('Aktifkan Paket Patungan')->default(true)->live(),
                        Toggle::make('enable_private')->label('Aktifkan Paket Private')->default(true),
                    ]),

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
                            ->required(),

                        FileUpload::make('photo')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->required(),

                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('IDR')
                            ->live() // Enables real-time updates
                            ->numeric()->minValue(0)
                            ->visible(fn($record) => $record?->packages()->count() === 0)
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                $price = $get('price');
                                $capacity = $get('capacity');
                                if ($capacity > 0) {
                                    $set('price_per_person', $price / $capacity);
                                } else {
                                    $set('price_per_person', null);
                                }
                            }),

                        TextInput::make('capacity')
                            ->live() // Enables real-time updates
                            ->required()
                            ->numeric()->minValue(2)
                            ->prefix('People')
                            ->visible(fn($get) => $get('enable_patungan') === true)
                            ->helperText('Wajib > 1 untuk paket Patungan')
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                $price = $get('price');
                                $capacity = $get('capacity');
                                if ($capacity > 0) {
                                    $set('price_per_person', $price / $capacity);
                                } else {
                                    $set('price_per_person', null);
                                }
                            }),

                        TextInput::make('price_per_person')
                            ->numeric()
                            ->readOnly()
                            ->prefix('IDR')
                            ->numeric()->minValue(0)
                            ->visible(fn($get) => $get('enable_patungan') === true)
                            ->afterStateHydrated(function (callable $get, callable $set) {
                                $price = $get('price');
                                $capacity = $get('capacity');
                                if ($capacity > 0) {
                                    $set('price_per_person', $price / $capacity);
                                } else {
                                    $set('price_per_person', null);
                                }
                            }),

                        TextInput::make('duration')
                            ->required()
                            ->numeric()
                            ->numeric()->minValue(1)
                            ->visible(fn($get) => $get('enable_patungan') === true)
                            ->prefix('Month'),
                    ]),

                Fieldset::make('Additional')
                    ->schema([

                        Textarea::make('about')
                            ->required(),

                        Repeater::make('keypoints')
                            ->relationship('keypoints')
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                            ]),

                        Select::make('is_popular')
                            ->options([
                                true => 'Popular',
                                false => 'Not Popular',
                            ])
                            ->required(),
                    ]),

            ]);
    }
}
