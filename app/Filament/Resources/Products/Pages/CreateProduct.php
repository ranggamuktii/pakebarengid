<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterCreate(): void
    {
        $data    = $this->form->getState();
        $cap     = (int) ($data['patungan_capacity'] ?? 0);
        $price   = (int) ($data['patungan_price'] ?? 0);
        $durV    = (int) ($data['patungan_duration_value'] ?? 0);
        $durU    = $data['patungan_duration_unit'] ?? 'month';
        $enabled = (bool) ($data['patungan_is_enabled'] ?? true);
        $markPopular = (bool) ($data['patungan_is_popular'] ?? false);

        if ($cap > 0 && $price >= 0 && $durV > 0) {
            $pkg = $this->record->packages()->updateOrCreate(
                ['name' => 'Sharing Pakebareng'],
                [
                    'type'           => ($cap === 1 ? 'private' : 'patungan'),
                    'is_private'     => ($cap === 1),
                    'is_enabled'     => $enabled,
                    'seats'          => $cap,
                    'price_total'    => $price,
                    'price_per_seat' => (int) floor($price / max(1, $cap)),
                ]
            );

            $detail = $pkg->details()->updateOrCreate(
                [
                    'duration_value' => $durV,
                    'duration_unit'  => $durU,
                    'price'          => (int) floor($price / max(1, $cap)),
                ],
                [
                    'is_active'  => true,
                    'is_popular' => false, // set default, enforce unik di bawah
                ]
            );

            // Enforce popular unik (jika diminta dari form)
            if ($markPopular) {
                // matikan semua popular di semua detail produk ini
                $this->record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
                // aktifkan popular pada detail patungan
                $detail->update(['is_popular' => true]);
            }
        }
    }
}
