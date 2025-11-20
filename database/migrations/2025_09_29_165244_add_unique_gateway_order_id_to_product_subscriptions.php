<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('product_subscriptions', 'gateway_order_id')) {
                $table->string('gateway_order_id')->nullable()->index();
            }
            $table->unique('gateway_order_id', 'uniq_gateway_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->dropUnique('uniq_gateway_order_id');
        });
    }
};
