<?php

namespace App\Filament\Resources\ProductPackages\Pages;

use App\Filament\Resources\ProductPackages\ProductPackageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductPackage extends CreateRecord
{
    protected static string $resource = ProductPackageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (!empty($data['is_default'])) {
            $model = static::getModel();
            $model::where('product_id', $data['product_id'])->update(['is_default' => false]);
        }
        return $data;
    }
}
