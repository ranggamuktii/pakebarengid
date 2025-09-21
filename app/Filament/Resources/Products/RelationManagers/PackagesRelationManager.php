<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Tables;
use Filament\Forms\Components\Hidden;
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
use Filament\Actions\BulkActionGroup;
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
                    ->label('Nama Paket')->required()
                    ->disabled(fn($get) => $get('enable_patungan') === true)
                    ->afterStateUpdated(function ($set, $state,  $get) {
                        if ($get('enable_patungan') === true) $set('name', 'Sharing Pakebareng');
                    })
                    ->afterStateHydrated(function ($set, $state,  $get) {
                        if ($get('enable_patungan') === true) $set('name', 'Sharing Pakebareng');
                    }),

                Toggle::make('is_enabled')->label('Aktif')->default(true),
                Toggle::make('enable_patungan')->label('Aktifkan Paket Patungan')->default(false)->live(),

                TextInput::make('price_total')->label('Price')->numeric()->minValue(0)
                    ->visible(fn($get) => $get('enable_patungan') === true)->live()
                    ->afterStateUpdated(function ($set, $state,  $get) {
                        $seats = max(1, (int) ($get('seats') ?? 1));
                        $set('price_per_seat', (int) floor(((int) $state) / $seats));
                    }),

                TextInput::make('seats')->label('Capacity')->numeric()->minValue(1)
                    ->visible(fn($get) => $get('enable_patungan') === true)->live()
                    ->afterStateUpdated(function ($set, $state,  $get) {
                        $price = (int) ($get('price_total') ?? 0);
                        $seats = max(1, (int) $state);
                        $set('price_per_seat', $seats > 0 ? (int) floor($price / $seats) : 0);
                    })
                    ->afterStateHydrated(function ($set, $state) {
                        if (empty($state)) $set('seats', 1);
                    }),

                TextInput::make('price_per_seat')->label('Price per person')->numeric()->minValue(0)
                    ->readOnly()->visible(fn($get) => $get('enable_patungan') === true),

                TextInput::make('duration_value')->label('Duration')->numeric()->minValue(1)
                    ->visible(fn($get) => $get('enable_patungan') === true),

                Select::make('duration_unit')->label('Unit')->options([
                    'hour' => 'Hour',
                    'day' => 'Day',
                    'week' => 'Week',
                    'month' => 'Month',
                    'cycle' => 'Cycle',
                    'lifetime' => 'Lifetime'
                ])->visible(fn($get) => $get('enable_patungan') === true),

                Hidden::make('type')->dehydrated()
                    ->default(fn($get) => $get('enable_patungan') ? 'patungan' : (((int)($get('seats') ?? 1) === 1) ? 'private' : 'patungan')),
                Hidden::make('is_private')->dehydrated()
                    ->default(fn($get) => $get('enable_patungan') ? false : ((int)($get('seats') ?? 1) === 1)),

                Repeater::make('details')->relationship('details')
                    ->label('Detail Paket & Harga')->minItems(1)->columns(4)->columnSpanFull()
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
                        Toggle::make('is_popular')->label('Popular')->default(false), // <-- di DETAIL
                        Toggle::make('is_active')->label('Aktif')->default(true)->columnSpanFull(),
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
