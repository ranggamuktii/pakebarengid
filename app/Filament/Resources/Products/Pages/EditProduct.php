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

        // Upsert Patungan (sama seperti sebelumnya)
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
                    'is_popular' => false,
                ]
            );
        }

        // ambil satu detail populer dari repeater (jika ada)
        $repeaterPopularDetailId = null;
        foreach (($data['packages'] ?? []) as $pkg) {
            foreach (($pkg['details'] ?? []) as $det) {
                if (!empty($det['is_popular']) && !empty($det['id'])) {
                    $repeaterPopularDetailId = (int) $det['id'];
                    break 2;
                }
            }
        }

        // enforce unik: reset semua
        $this->record->packages()->each(fn($p) => $p->details()->update(['is_popular' => false]));
        if ($this->record->popular_detail_id) {
            \App\Models\ProductPackageDetail::whereKey($this->record->popular_detail_id)
                ->update(['is_popular' => true]);
        } elseif ($patunganWantPopular && $patunganDetail) {
            // kalau tidak ada yang populer dari repeater, barulah patungan boleh aktif
            $patunganDetail->update(['is_popular' => true]);
        } else {
            // safety: jika admin centang banyak via repeater (tanpa id karena baru),
            // pilih satu termurah dari DB untuk aktifkan
            $all = $this->record->packages()->with('details')->get()->flatMap->details;
            $cheapest = $all->sortBy('price')->first();
            if ($cheapest) $cheapest->update(['is_popular' => true]);
        }
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ambil “Sharing Pakebareng” jika ada
        $pkg = $this->record->packages()
            ->where('name', 'Sharing Pakebareng')
            ->with(['details' => function ($q) {
                $q->orderBy('price');
            }])
            ->first();

        if ($pkg) {
            $detail = $pkg->details->first();
            $data['patungan_is_enabled']      = (bool) $pkg->is_enabled;
            $data['patungan_price']           = (int) ($pkg->price_total ?? 0);
            $data['patungan_capacity']        = (int) ($pkg->seats ?? 1);
            $data['patungan_price_per_person']   = (int) floor(($pkg->price_total ?? 0) / max(1, ($pkg->seats ?? 1)));
            $data['patungan_duration_value']  = (int) ($detail->duration_value ?? 1);
            $data['patungan_duration_unit']   = $detail->duration_unit ?? 'month';
            // opsional jika Anda simpan popular via dropdown:
            // $data['popular_detail_id']     = $this->record->popular_detail_id;
        }

        return $data;
    }
}
