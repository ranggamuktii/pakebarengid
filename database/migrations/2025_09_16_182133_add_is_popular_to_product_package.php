<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_packages', function (Blueprint $t) {
            if (!Schema::hasColumn('product_packages', 'is_popular')) {
                $t->boolean('is_popular')->default(false);
            }
            if (!Schema::hasColumn('product_packages', 'is_private')) {
                $t->boolean('is_private')->default(false);
            }
        });
    }
    public function down(): void
    {
        Schema::table('product_packages', function (Blueprint $t) {
            if (Schema::hasColumn('product_packages', 'is_popular')) $t->dropColumn('is_popular');
            if (Schema::hasColumn('product_packages', 'is_private')) $t->dropColumn('is_private');
        });
    }
};
