<?php

namespace App\Filament\Resources\ProductSubscriptions\Pages;

use App\Filament\Resources\ProductSubscriptions\ProductSubscriptionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProductSubscription extends EditRecord
{
    protected static string $resource = ProductSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
