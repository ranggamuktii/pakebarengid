<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('product_package_details', function (Blueprint $t) {
            if (!Schema::hasColumn('product_package_details', 'is_popular')) {
                $t->boolean('is_popular')->default(false)->after('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_package_details', function (Blueprint $table) {
            //
        });
    }
};
