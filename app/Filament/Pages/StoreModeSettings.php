<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Models\Setting;
use Filament\Forms;
use Filament\Notifications\Notification;

class StoreModeSettings extends Page implements HasForms
{
    use InteractsWithForms;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog';
    protected string $view = 'filament.pages.store-mode-settings';
    protected static ?string $navigationLabel = 'Store Mode';
    protected static ?string $title = 'Store Mode';
    public $store_mode = null;

    public function mount()
    {
        // Pastikan ada data store_mode di database
        $current = Setting::getValue('store_mode');
        if ($current === null) {
            Setting::setValue('store_mode', 'open');
            $current = 'open';
        }
        $this->store_mode = $current;
    }

    public function save()
    {
        Setting::setValue('store_mode', $this->store_mode);
        \Filament\Notifications\Notification::make()
            ->title('Store mode updated!')
            ->success()
            ->send();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Select::make('store_mode')
                ->label('Store Mode')
                ->options([
                    'open' => 'Open',
                    'maintenance' => 'Maintenance',
                ])
                ->required(),
        ];
    }

    protected function getFormModel(): string
    {
        return static::class;
    }
}
