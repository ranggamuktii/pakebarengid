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
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\DatePicker;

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
        $count = Auth::user()->unreadNotifications->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return Auth::user()->unreadNotifications->count() > 0 ? 'warning' : null;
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
                    ->label('Mark All as Read')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Mark All as Read')
                    ->modalDescription('Are you sure you want to mark all notifications as read?')
                    ->action(fn() => optional(Auth::user())->unreadNotifications->markAsRead()),
            ])

            ->columns([
                TextColumn::make('index')
                    ->label('#')
                    ->rowIndex()
                    ->alignCenter(),

                IconColumn::make('read_at')
                    ->label('Status')
                    ->icon(fn(?string $state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-bell-alert')
                    ->color(fn(?string $state) => $state ? 'success' : 'warning')
                    ->size('lg')
                    ->alignCenter()
                    ->tooltip(fn(?string $state) => $state ? 'Read' : 'Unread'),

                BadgeColumn::make('type')
                    ->label('Type')
                    ->formatStateUsing(fn(string $state) => class_basename($state))
                    ->colors([
                        'success' => fn($state) => str_contains($state, 'OrderConfirmed'),
                        'info' => fn($state) => str_contains($state, 'NewSubscription'),
                        'warning' => fn($state) => str_contains($state, 'Booking'),
                        'gray' => fn($state) => true,
                    ])
                    ->icon('heroicon-o-tag'),

                TextColumn::make('data.title')
                    ->label('Title')
                    ->weight('bold')
                    ->wrap()
                    ->searchable()
                    ->icon('heroicon-o-information-circle'),

                TextColumn::make('data.trx')
                    ->label('Transaction ID')
                    ->copyable()
                    ->icon('heroicon-o-hashtag')
                    ->toggleable(),

                TextColumn::make('data.product')
                    ->label('Product')
                    ->icon('heroicon-o-cube')
                    ->toggleable(),

                TextColumn::make('data.message')
                    ->label('Message')
                    ->limit(100)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Time')
                    ->since()
                    ->sortable()
                    ->icon('heroicon-o-clock')
                    ->tooltip(fn($record) => $record->created_at->format('d M Y, H:i:s')),

                TextColumn::make('read_at')
                    ->label('Read At')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->icon('heroicon-o-check-badge')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('read_status')
                    ->label('Status')
                    ->default('unread')
                    ->options([
                        'unread' => 'Unread Only',
                        'read' => 'Read Only',
                        'all' => 'All Notifications',
                    ])
                    ->query(function (Builder $q, array $data) {
                        $value = $data['value'] ?? 'unread';
                        if ($value === 'unread') {
                            $q->whereNull('read_at');
                        } elseif ($value === 'read') {
                            $q->whereNotNull('read_at');
                        }
                    })
                    ->indicator('Status'),

                SelectFilter::make('type')
                    ->label('Notification Type')
                    ->options(function () {
                        return Auth::user()
                            ->notifications()
                            ->distinct()
                            ->pluck('type')
                            ->mapWithKeys(fn($type) => [$type => class_basename($type)])
                            ->toArray();
                    })
                    ->indicator('Type'),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')
                            ->label('From Date'),
                        DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators[] = 'From: ' . \Carbon\Carbon::parse($data['from'])->toFormattedDateString();
                        }
                        if ($data['until'] ?? null) {
                            $indicators[] = 'Until: ' . \Carbon\Carbon::parse($data['until'])->toFormattedDateString();
                        }
                        return $indicators;
                    }),
            ])

            ->recordActions([
                Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->iconButton()
                    ->tooltip('Open link')
                    ->url(fn($record) => data_get($record, 'data.url'))
                    ->openUrlInNewTab()
                    ->visible(fn($record) => filled(data_get($record, 'data.url'))),

                Action::make('mark_read')
                    ->label('Mark as Read')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Mark as read')
                    ->color('success')
                    ->visible(fn($record) => is_null($record->read_at))
                    ->action(fn($record) => $record->markAsRead()),

                Action::make('mark_unread')
                    ->label('Mark as Unread')
                    ->icon('heroicon-o-bell-alert')
                    ->iconButton()
                    ->tooltip('Mark as unread')
                    ->color('warning')
                    ->visible(fn($record) => !is_null($record->read_at))
                    ->action(fn($record) => $record->update(['read_at' => null])),

                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete notification'),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_mark_read')
                        ->label('Mark as Read')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                if (is_null($record->read_at)) $record->markAsRead();
                            });
                        }),

                    BulkAction::make('bulk_mark_unread')
                        ->label('Mark as Unread')
                        ->icon('heroicon-o-bell-alert')
                        ->color('warning')
                        ->action(function ($records) {
                            $records->each(fn($record) => $record->update(['read_at' => null]));
                        }),

                    DeleteBulkAction::make(),
                ]),
            ])

            ->emptyStateIcon('heroicon-o-bell-slash')
            ->emptyStateHeading('Tidak ada notifikasi')
            ->emptyStateDescription('Notifikasi akan muncul di sini ketika ada aktivitas.');
    }
}
