<?php

namespace App\Filament\Resources\SubscriptionGroups\Pages;

use App\Filament\Resources\SubscriptionGroups\SubscriptionGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSubscriptionGroup extends EditRecord
{
    protected static string $resource = SubscriptionGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
