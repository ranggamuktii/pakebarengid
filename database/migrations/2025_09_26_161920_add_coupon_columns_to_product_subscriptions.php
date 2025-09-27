<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->unsignedBigInteger('coupon_id')->nullable()->after('price');
            $t->string('coupon_code')->nullable()->after('coupon_id');
            $t->unsignedInteger('discount_amount')->default(0)->after('coupon_code');

            $t->foreign('coupon_id')->references('id')->on('coupons')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->dropForeign(['coupon_id']);
            $t->dropColumn(['coupon_id', 'coupon_code', 'discount_amount']);
        });
    }
};
