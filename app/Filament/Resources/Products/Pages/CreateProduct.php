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

        // 1) Upsert Paket Patungan + detail (tetap sama seperti sebelumnya)
        $cap     = (int) ($data['patungan_capacity'] ?? 0);
        $price   = (int) ($data['patungan_price'] ?? 0);
        $durV    = (int) ($data['patungan_duration_value'] ?? 0);
        $durU    = $data['patungan_duration_unit'] ?? 'month';
        $enabled = (bool) ($data['patungan_is_enabled'] ?? true);
        $patunganWantPopular = (bool) ($data['patungan_is_popular'] ?? false);

        $patunganDetail = null;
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

            $patunganDetail = $pkg->details()->updateOrCreate(
                [
                    'duration_value' => $durV,
                    'duration_unit'  => $durU,
                    'price'          => (int) floor($price / max(1, $cap)),
                ],
                [
                    'is_active'  => true,
                    'is_popular' => false, // default
                ]
            );
        }

        // 2) Cari kandidat popular dari repeater "Paket Sharing"
        $repeaterPopularDetailId = null;
        foreach (($data['packages'] ?? []) as $pkg) {
            foreach (($pkg['details'] ?? []) as $det) {
                if (!empty($det['is_popular']) && !empty($det['id'])) {
                    $repeaterPopularDetailId = (int) $det['id'];
                    break 2;
                }
            }
        }

        // 3) Enforce unik: kalau ada detail populer dari repeater -> patungan tidak boleh populer
        $this->record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
        if ($this->record->popular_detail_id) {
            \App\Models\ProductPackageDetail::whereKey($this->record->popular_detail_id)
                ->update(['is_popular' => true]);
        } elseif ($patunganWantPopular && $patunganDetail) {
            // jika TIDAK ada repeater popular barulah patungan boleh populer
            $patunganDetail->update(['is_popular' => true]);
        }
    }
}
