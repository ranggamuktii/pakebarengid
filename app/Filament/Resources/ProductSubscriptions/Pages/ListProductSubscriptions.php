<?php

namespace App\Filament\Resources\ProductSubscriptions\Pages;

use App\Filament\Resources\ProductSubscriptions\ProductSubscriptionResource;
use App\Filament\Widgets\ProductSubscriptionStats;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;


class ListProductSubscriptions extends ListRecords
{
    protected static string $resource = ProductSubscriptionResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            ProductSubscriptionStats::make(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
