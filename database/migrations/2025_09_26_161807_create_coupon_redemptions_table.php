<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupon_redemptions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('coupon_id');
            $t->unsignedBigInteger('product_subscription_id')->nullable(); // akan terisi setelah paymentStore sukses
            $t->string('email');           // identitas pengguna (bisa pakai user_id kalau wajib login)
            $t->string('booking_trx_id')->nullable();
            $t->unsignedInteger('discount_amount'); // rupiah yang benar2 dipakai
            $t->timestamps();

            $t->foreign('coupon_id')->references('id')->on('coupons')->cascadeOnDelete();
            $t->foreign('product_subscription_id')->references('id')->on('product_subscriptions')->nullOnDelete();
            $t->index(['coupon_id', 'email']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('coupon_redemptions');
    }
};
