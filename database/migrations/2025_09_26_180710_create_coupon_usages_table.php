<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupon_usages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('coupon_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_subscription_id')->nullable()->constrained()->nullOnDelete();

            $t->string('email')->index();
            $t->string('phone')->nullable();

            $t->unsignedInteger('discount_amount');
            $t->timestamp('used_at');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
    }
};
