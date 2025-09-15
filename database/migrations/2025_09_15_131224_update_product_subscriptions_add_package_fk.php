<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->foreignId('product_package_id')->nullable()->constrained('product_packages')->nullOnDelete();
            $t->unique('booking_trx_id', 'ps_booking_trx_unique');
        });
    }
    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->dropConstrainedForeignId('product_package_id');
            $t->dropUnique('ps_booking_trx_unique');
        });
    }
};
