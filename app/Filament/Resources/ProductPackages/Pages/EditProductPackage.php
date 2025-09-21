<?php

namespace App\Filament\Resources\ProductPackages\Pages;

use App\Filament\Resources\ProductPackages\ProductPackageResource;
use Filament\Resources\Pages\EditRecord;

class EditProductPackage extends EditRecord
{
    protected static string $resource = ProductPackageResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['is_default'])) {
            $record = $this->record;
            $record->newQuery()
                ->where('product_id', $record->product_id)
                ->whereKeyNot($record->getKey())
                ->update(['is_default' => false]);
        }
        return $data;
    }
}
