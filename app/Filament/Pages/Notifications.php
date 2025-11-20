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
    protected static ?string $navigationLabel = 'Notifications';
    protected static  UnitEnum|string|null $navigationGroup = 'System';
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
                    ->label('Mark all as read')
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

                TextColumn::make('data.title')
                    ->label('Title')
                    ->weight('semibold')
                    ->limit(60)
                    ->searchable(),

                TextColumn::make('data.message')
                    ->label('Message')
                    ->limit(80)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('created_at')
                    ->since()
                    ->label('Time')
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
                    ->label('Show')
                    ->default('unread')
                    ->options(['unread' => 'Unread', 'all' => 'All'])
                    ->query(function (Builder $q, array $data) {
                        if (($data['value'] ?? 'unread') === 'unread') {
                            $q->whereNull('read_at');
                        }
                    }),
            ])

            ->actions([
                Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn($record) => data_get($record, 'data.url'))
                    ->openUrlInNewTab()
                    ->hidden(fn($record) => blank(data_get($record, 'data.url'))),

                Action::make('mark_read')
                    ->label('Mark read')
                    ->icon('heroicon-o-check-circle')
                    ->visible(fn($record) => is_null($record->read_at))
                    ->action(fn($record) => $record->markAsRead()),

                DeleteAction::make(),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_mark_read')
                        ->label('Mark selected as read')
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
            ->emptyStateHeading('No notifications')
            ->emptyStateDescription('You’ll see notifications here when events happen.');
    }
}
