<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subscription_groups', function (Blueprint $t) {
            $t->foreignId('product_package_id')->nullable()->constrained('product_packages')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('subscription_groups', function (Blueprint $t) {
            $t->dropConstrainedForeignId('product_package_id');
        });
    }
};
