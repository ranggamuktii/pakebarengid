<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Schemas\Components\Fieldset;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class PackagesRelationManager extends RelationManager
{
    protected static string $relationship = 'packages';
    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Fieldset::make('Detail Paket')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->columnSpanFull(),

                        Select::make('type')
                            ->options(['patungan' => 'Patungan', 'private' => 'Private'])
                            ->required()
                            ->live(),

                        TextInput::make('seats')
                            ->numeric()
                            ->minValue(1)
                            ->nullable(),

                        Toggle::make('is_enabled')
                            ->label('Aktif')
                            ->default(true),
                        Toggle::make('is_default')
                            ->label('Default')
                            ->default(false)
                            ->helperText('Hanya satu default per produk'),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                    ]),

                Fieldset::make('Harga dan Durasi')
                    ->schema([
                        TextInput::make('price_per_seat')->numeric()->minValue(0)
                            ->visible(fn($get) => $get('type') === 'patungan')->nullable(),
                        TextInput::make('price_total')->numeric()->minValue(0)
                            ->visible(fn($get) => $get('type') === 'private')->nullable(),

                        TextInput::make('duration_value')->numeric()->minValue(1)->required(),
                        Select::make('duration_unit')->required()->options([
                            'hour' => 'Hour',
                            'day' => 'Day',
                            'week' => 'Week',
                            'month' => 'Month',
                            'cycle' => 'Cycle',
                            'lifetime' => 'Lifetime'
                        ]),
                    ])
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                // 1. BadgeColumn diganti dengan TextColumn + ->badge()
                TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'patungan' => 'primary',
                        'private' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('seats'),
                TextColumn::make('price_per_seat')->label('Rp/Seat'),
                TextColumn::make('price_total')->label('Rp Total'),
                IconColumn::make('is_default')->boolean(),
                IconColumn::make('is_enabled')->boolean(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        if (!empty($data['is_default'])) {
                            $this->getOwnerRecord()->packages()->update(['is_default' => false]);
                        }
                        return $data;
                    }),
            ])
            ->recordActions([
                // 2. Perbaikan pada EditAction
                EditAction::make()
                    ->mutateFormDataUsing(function (Model $record, array $data): array {
                        if (!empty($data['is_default'])) {
                            $this->getOwnerRecord()->packages()
                                ->whereKeyNot($record->getKey())
                                ->update(['is_default' => false]);
                        }
                        return $data;
                    }),
                DeleteAction::make(),
            ]);
    }
}
