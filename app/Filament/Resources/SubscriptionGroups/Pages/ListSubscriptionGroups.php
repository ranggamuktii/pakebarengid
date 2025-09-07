<?php

namespace App\Filament\Resources\SubscriptionGroups\Pages;

use App\Filament\Resources\SubscriptionGroups\SubscriptionGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptionGroups extends ListRecords
{
    protected static string $resource = SubscriptionGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
