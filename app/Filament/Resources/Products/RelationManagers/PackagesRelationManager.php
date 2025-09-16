<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;

class PackagesRelationManager extends RelationManager
{
    protected static string $relationship = 'packages';
    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama Paket')
                    ->required(),
                Toggle::make('is_enabled')->label('Aktif')->default(true),
                Toggle::make('is_popular')->label('Popular')->default(false),

                Repeater::make('details')
                    ->relationship('details')
                    ->label('Detail Paket & Harga')
                    ->minItems(1)
                    ->columns(3)
                    ->schema([
                        TextInput::make('duration_value')->label('Durasi')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        Select::make('duration_unit')
                            ->label('Satuan')
                            ->required()
                            ->options(['hour' => 'Hour', 'day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'cycle' => 'Cycle', 'lifetime' => 'Lifetime']),
                        TextInput::make('price')
                            ->label(fn($get) => $get('../../type') === 'patungan' ? 'Harga per Orang' : 'Harga (Total)')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        Toggle::make('is_active')->label('Aktif')
                            ->default(true)
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),
                IconColumn::make('is_enabled')
                    ->boolean()->label('Aktif'),
                IconColumn::make('is_popular')->boolean()
                    ->label('Popular'),
                TextColumn::make('details_count')
                    ->counts('details')
                    ->label('Varian')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->label('Update'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->bulkActions([
                DeleteBulkAction::make()
            ]);
    }
}
