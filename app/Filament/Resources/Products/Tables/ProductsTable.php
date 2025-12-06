<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\Action;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('index')
                    ->label('#')
                    ->rowIndex()
                    ->alignCenter(),

                ImageColumn::make('photo')
                    ->disk('public')
                    ->label('Photo')
                    ->circular()
                    ->size(60)
                    ->defaultImageUrl(url('/images/no-image.png')),

                TextColumn::make('name')
                    ->label('Product Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-cube')
                    ->description(fn($record) => $record->tagline)
                    ->wrap(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-link')
                    ->toggleable(isToggledHiddenByDefault: true),

                BadgeColumn::make('packages_count')
                    ->counts('packages')
                    ->label('Packages')
                    ->colors([
                        'danger' => fn($state) => $state === 0,
                        'warning' => fn($state) => $state >= 1 && $state <= 3,
                        'success' => fn($state) => $state > 3,
                    ])
                    ->icon('heroicon-o-rectangle-stack')
                    ->sortable(),

                IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus')
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('duration')
                    ->label('Duration')
                    ->suffix(' days')
                    ->icon('heroicon-o-clock')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('capacity')
                    ->label('Capacity')
                    ->suffix(' users')
                    ->icon('heroicon-o-users')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->icon('heroicon-o-clock')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Deleted')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->icon('heroicon-o-trash')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label('Archived Products')
                    ->placeholder('Without archived')
                    ->trueLabel('With archived')
                    ->falseLabel('Only archived')
                    ->native(false),

                TernaryFilter::make('is_popular')
                    ->label('Popular Status')
                    ->placeholder('All products')
                    ->trueLabel('Popular only')
                    ->falseLabel('Non-popular')
                    ->indicator('Popular'),

                SelectFilter::make('packages_count')
                    ->label('Package Count')
                    ->options([
                        '0' => 'No packages',
                        '1-3' => '1-3 packages',
                        '4+' => '4+ packages',
                    ])
                    ->query(function ($query, $data) {
                        if ($data['value'] === '0') {
                            return $query->has('packages', '=', 0);
                        } elseif ($data['value'] === '1-3') {
                            return $query->has('packages', '>=', 1)->has('packages', '<=', 3);
                        } elseif ($data['value'] === '4+') {
                            return $query->has('packages', '>=', 4);
                        }
                        return $query;
                    })
                    ->indicator('Packages'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->iconButton()
                    ->tooltip('View product'),
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit product'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete product'),
                RestoreAction::make()
                    ->iconButton()
                    ->tooltip('Restore product'),
                ForceDeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete permanently'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->poll('30s')
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
    }
}
