<?php

namespace App\Filament\Resources\ProductPackages\Pages;

use App\Filament\Resources\ProductPackages\ProductPackageResource;
use Filament\Resources\Pages\ListRecords;

class ListProductPackages extends ListRecords
{
    protected static string $resource = ProductPackageResource::class;
}
