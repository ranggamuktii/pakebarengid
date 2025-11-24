<?php

namespace App\Filament\Pages;

use UnitEnum;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class Notifications extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon  = 'heroicon-o-bell';
    protected static ?string $navigationLabel = 'Notifikasi';
    protected static  UnitEnum|string|null $navigationGroup = 'Sistem';
    protected static ?string $slug = 'notifications';
    protected static ?int    $navigationSort  = 1;
    protected string $view = 'filament.pages.notifications';

    public static function getNavigationBadge(): ?string
    {
        return (string) Auth::user()->unreadNotifications->count();
    }

    public function table(Table $table): Table
    {
        $query = fn(): Builder => Auth::user()
            ->notifications()
            ->getQuery()
            ->latest();

        return $table
            ->query($query)

            ->headerActions([
                Action::make('mark_all_read')
                    ->label('Tandai semua telah dibaca')
                    ->icon('heroicon-o-check-circle')
                    ->color('gray')
                    ->action(fn() => optional(Auth::user())->unreadNotifications->markAsRead()),
            ])

            ->columns([
                IconColumn::make('read_at')
                    ->label('')
                    ->icon(fn(?string $state) => $state ? 'heroicon-o-check' : 'heroicon-o-bell-alert')
                    ->color(fn(?string $state) => $state ? 'gray' : 'warning')
                    ->size('sm'),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->formatStateUsing(fn(string $state) => class_basename($state))
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('data.title')
                    ->label('Judul')
                    ->weight('semibold')
                    ->limit(60)
                    ->searchable(),

                TextColumn::make('data.trx')
                    ->label('Kode')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('data.product')
                    ->label('Produk')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('data.message')
                    ->label('Detail')
                    ->limit(80)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('created_at')
                    ->since()
                    ->label('Waktu')
                    ->sortable(),

                TextColumn::make('data.url')
                    ->label('URL')
                    ->url(fn($record) => data_get($record, 'data.url'))
                    ->openUrlInNewTab()
                    ->limit(40)
                    ->color('primary')
                    ->visible(fn($record) => filled(data_get($record, 'data.url'))),
            ])

            ->filters([
                SelectFilter::make('show')
                    ->label('Tampilkan')
                    ->default('unread')
                    ->options(['unread' => 'Belum dibaca', 'all' => 'Semua'])
                    ->query(function (Builder $q, array $data) {
                        if (($data['value'] ?? 'unread') === 'unread') {
                            $q->whereNull('read_at');
                        }
                    }),
            ])

            ->actions([
                Action::make('open')
                    ->label('Buka')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn($record) => data_get($record, 'data.url'))
                    ->openUrlInNewTab()
                    ->hidden(fn($record) => blank(data_get($record, 'data.url'))),

                Action::make('mark_read')
                    ->label('Tandai dibaca')
                    ->icon('heroicon-o-check-circle')
                    ->visible(fn($record) => is_null($record->read_at))
                    ->action(fn($record) => $record->markAsRead()),

                DeleteAction::make(),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_mark_read')
                        ->label('Tandai terpilih telah dibaca')
                        ->icon('heroicon-o-check-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                if (is_null($record->read_at)) $record->markAsRead();
                            });
                        }),
                    DeleteBulkAction::make(),
                ]),
            ])

            ->emptyStateIcon('heroicon-o-bell-slash')
            ->emptyStateHeading('Tidak ada notifikasi')
            ->emptyStateDescription('Notifikasi akan muncul di sini ketika ada aktivitas.');
    }
}
