<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // a) usage_count default 0 not null
        Schema::table('coupons', function (Blueprint $table) {
            // butuh doctrine/dbal jika CHANGE; jika belum ada, buat kolom baru lalu salin data.
            $table->unsignedInteger('usage_count')->default(0)->nullable(false)->change();
        });

        // b) unique pair (coupon_id, product_subscription_id)
        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->unique(
                ['coupon_id', 'product_subscription_id'],
                'coupon_usages_coupon_subscription_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->dropUnique('coupon_usages_coupon_subscription_unique');
        });
    }
};
