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
        $data    = $this->form->getState();
        $cap     = (int) ($data['patungan_capacity'] ?? 0);
        $price   = (int) ($data['patungan_price'] ?? 0);
        $durV    = (int) ($data['patungan_duration_value'] ?? 0);
        $durU    = $data['patungan_duration_unit'] ?? 'month';
        $enabled = (bool) ($data['patungan_is_enabled'] ?? true);
        $markPopular = (bool) ($data['patungan_is_popular'] ?? false);

        $detailForPopular = null;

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
                    'is_popular' => false,
                ]
            );

            $detailForPopular = $detail;
        }

        // Enforce popular unik jika user menandai patungan_is_popular
        if ($markPopular && $detailForPopular) {
            $this->record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
            $detailForPopular->update(['is_popular' => true]);
        }

        // Tambahan safety: jika lebih dari satu detail popular tersisa (misal dari repeater),
        // sisakan hanya satu (yang termurah).
        $allDetails = $this->record->packages()->with('details')->get()
            ->flatMap->details;

        $popularIds = $allDetails->where('is_popular', true)->pluck('id')->values();
        if ($popularIds->count() > 1) {
            // matikan semua
            $this->record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
            // aktifkan yang termurah
            $cheapest = $allDetails->sortBy('price')->first();
            if ($cheapest) {
                $cheapest->update(['is_popular' => true]);
            }
        }
    }
}
