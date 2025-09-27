<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('coupon_usages', function (Blueprint $table) {
            // unique gabungan: 1 kupon x 1 subscription hanya boleh 1 baris
            $table->unique(['coupon_id', 'product_subscription_id'], 'coupon_usage_unique');
        });
    }

    public function down(): void
    {
        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->dropUnique('coupon_usage_unique');
        });
    }
};
