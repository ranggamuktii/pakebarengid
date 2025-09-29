<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->string('customer_bank_name')->nullable()->change();
            $t->string('customer_bank_number')->nullable()->change();
            $t->string('customer_bank_account')->nullable()->change();
        });
    }
    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->string('customer_bank_name')->nullable(false)->change();
            $t->string('customer_bank_number')->nullable(false)->change();
            $t->string('customer_bank_account')->nullable(false)->change();
        });
    }
};
