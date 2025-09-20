<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $data = $this->form->getState();

        $cap   = (int) ($data['patungan_capacity'] ?? 0);
        $price = (int) ($data['patungan_price'] ?? 0);
        $durV  = (int) ($data['patungan_duration_value'] ?? 0);
        $durU  = $data['patungan_duration_unit'] ?? 'month';
        $enabled = (bool) ($data['patungan_is_enabled'] ?? true);

        // Jika field diisi, upsert; jika kosong semua, tidak mengubah paket existing
        if ($cap > 0 && $price >= 0 && $durV > 0) {
            $pkg = $this->record->packages()->updateOrCreate(
                ['name' => 'Sharing Pakebareng'],
                [
                    'type'          => ($cap === 1 ? 'private' : 'patungan'),
                    'is_private'    => ($cap === 1),
                    'is_enabled'    => $enabled,
                    'seats'         => $cap,
                    'price_total'   => $price,
                    'price_per_seat' => (int) floor($price / max(1, $cap)),
                ]
            );

            $pkg->details()->updateOrCreate(
                ['duration_value' => $durV, 'duration_unit' => $durU, 'price' => (int) floor($price / max(1, $cap))],
                ['is_active' => true, 'is_popular' => false]
            );
        }
    }
}
