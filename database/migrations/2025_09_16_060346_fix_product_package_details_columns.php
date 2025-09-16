<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tambah kolom yang hilang (safe: cek dulu)
        if (Schema::hasTable('product_package_details')) {
            Schema::table('product_package_details', function (Blueprint $t) {
                if (!Schema::hasColumn('product_package_details', 'product_package_id')) {
                    $t->foreignId('product_package_id')->after('id')
                        ->constrained('product_packages')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('product_package_details', 'duration_value')) {
                    $t->integer('duration_value')->after('product_package_id');
                }
                if (!Schema::hasColumn('product_package_details', 'duration_unit')) {
                    $t->enum('duration_unit', ['hour', 'day', 'week', 'month', 'cycle', 'lifetime'])
                        ->after('duration_value');
                }
                if (!Schema::hasColumn('product_package_details', 'price')) {
                    $t->integer('price')->after('duration_unit');
                }
                if (!Schema::hasColumn('product_package_details', 'is_active')) {
                    $t->boolean('is_active')->default(true)->after('price');
                }
                if (!Schema::hasColumn('product_package_details', 'created_at')) {
                    $t->timestamps();
                }
            });
        }
    }

    public function down(): void
    {
        // No-op (biarkan tetap ada)
    }
};
