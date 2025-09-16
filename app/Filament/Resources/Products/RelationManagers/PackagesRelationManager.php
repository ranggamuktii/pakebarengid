<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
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

                        Toggle::make('is_enabled')
                            ->label('Aktif')
                            ->default(true),

                        Toggle::make('is_default')
                            ->label('Default')
                            ->helperText('Hanya satu default per produk.'),

                        Toggle::make('is_popular')
                            ->label('Popular')
                            ->default(false),

                    ]),

                Repeater::make('details')
                    ->label('Detail Paket & Harga')
                    ->relationship('details')
                    ->label('Detail Paket & Harga')
                    ->relationship('details')
                    ->schema([
                        TextInput::make('duration_value')
                            ->label('Durasi')
                            ->numeric()->minValue(1)
                            ->required(),
                        Select::make('duration_unit')
                            ->label('Satuan')
                            ->options([
                                'hour' => 'Hour',
                                'day' => 'Day',
                                'week' => 'Week',
                                'month' => 'Month',
                                'cycle' => 'Cycle',
                                'lifetime' => 'Lifetime',
                            ])->required(),
                        TextInput::make('price')
                            ->label('Harga')
                            ->numeric()->minValue(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),

                Fieldset::make('Advanced')
                    ->schema([
                        Toggle::make('is_private')
                            ->label('Paket Private')
                            ->helperText('Jika aktif, paket ini diperlakukan sebagai Private.'),
                        TextInput::make('seats')
                            ->label('Seats (opsional)')
                            ->numeric()->minValue(1)
                            ->helperText('Patungan gunakan PRODUCT.capacity. Private default 1.'),
                        TextInput::make('sort_order')
                            ->label('Urutan (opsional)')
                            ->numeric()->default(0),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                // 1. BadgeColumn diganti dengan TextColumn + ->badge()
                IconColumn::make('is_default')
                    ->label('Default')->boolean(),

                IconColumn::make('is_enabled')
                    ->label('Aktif')->boolean(),

                IconColumn::make('is_popular')
                    ->label('Popular')->boolean(),

                BadgeColumn::make('is_private')
                    ->label('Jenis')
                    ->colors(['warning' => true])
                    ->formatStateUsing(fn($state) => $state ? 'Private' : 'Patungan'),

                TextColumn::make('details_count')
                    ->label('Varian')->counts('details')->sortable(),

                TextColumn::make('updated_at')
                    ->label('Update')->dateTime()->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        // Satu default per produk
                        if (!empty($data['is_default'])) {
                            $this->getOwnerRecord()->packages()->update(['is_default' => false]);
                        }
                        // Private: seat null → default 1
                        if (!empty($data['is_private']) && empty($data['seats'])) {
                            $data['seats'] = 1;
                        }
                        return $data;
                    }),
            ])
            ->recordActions([
                // 2. Perbaikan pada EditAction
                EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        if (!empty($data['is_default'])) {
                            $this->getOwnerRecord()->packages()
                                ->whereKeyNot($this->record->getKey())
                                ->update(['is_default' => false]);
                        }
                        if (!empty($data['is_private']) && empty($data['seats'])) {
                            $data['seats'] = 1;
                        }
                        return $data;
                    }),
                DeleteAction::make(),
            ]);
    }
}
