<?php

// database/migrations/2025_09_27_000001_add_midtrans_cols_to_product_subscriptions.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->string('payment_gateway')->nullable()->after('payment_method');
            $t->string('gateway_order_id')->nullable()->index()->after('payment_gateway');
            $t->string('gateway_transaction_id')->nullable()->after('gateway_order_id');
            $t->string('gateway_payment_type')->nullable()->after('gateway_transaction_id');
            $t->string('gateway_status')->nullable()->after('gateway_payment_type');
            $t->unsignedInteger('gateway_gross_amount')->nullable()->after('gateway_status');
            $t->string('snap_token')->nullable()->after('gateway_gross_amount');
            $t->string('snap_redirect_url')->nullable()->after('snap_token');
            $t->timestamp('paid_at')->nullable()->after('is_paid');
            $t->json('gateway_raw')->nullable()->after('snap_redirect_url');
        });
    }
    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $t) {
            $t->dropColumn([
                'payment_gateway',
                'gateway_order_id',
                'gateway_transaction_id',
                'gateway_payment_type',
                'gateway_status',
                'gateway_gross_amount',
                'snap_token',
                'snap_redirect_url',
                'paid_at',
                'gateway_raw'
            ]);
        });
    }
};
