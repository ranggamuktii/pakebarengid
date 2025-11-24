<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterCreate(): void
    {
        $data = $this->form->getState();

        // Logika lama patungan dihapus karena fitur sharing/grup dimatikan.
        // Admin bisa mengelola paket manual lewat repeater packages.
    }
}
