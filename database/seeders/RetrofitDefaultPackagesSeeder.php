<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetrofitDefaultPackagesSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->get();

        DB::transaction(function () use ($products) {
            foreach ($products as $p) {
                $exists = ProductPackage::where('product_id', $p->id)->exists();
                if ($exists) continue;

                ProductPackage::create([
                    'product_id'     => $p->id,
                    'name'           => 'Default',
                    'type'           => 'patungan',
                    'is_enabled'     => true,
                    'is_default'     => true,
                    'sort_order'     => 0,
                    'price_per_seat' => $p->price_per_person ?? 0,
                    'price_total'    => null,
                    'seats'          => $p->capacity ?? null,
                    'duration_value' => $p->duration ?? 1,
                    'duration_unit'  => 'month',
                ]);

                if (property_exists($p, 'enable_patungan')) {
                    $p->enable_patungan = true;
                    $p->enable_private  = $p->enable_private ?? true;
                    $p->save();
                }
            }
        });
    }
}
