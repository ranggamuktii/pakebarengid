<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            // detail varian paket (opsional)
            $table->unsignedBigInteger('product_package_detail_id')
                ->nullable()
                ->after('product_package_id');

            // metode/channel pembayaran (opsional, isi saat create)
            $table->string('payment_method', 100)
                ->nullable()
                ->after('customer_bank_name');

            // FK opsional (aman jika table ada)
            $table->foreign('product_package_detail_id')
                ->references('id')->on('product_package_details')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            if (Schema::hasColumn('product_subscriptions', 'product_package_detail_id')) {
                $table->dropForeign(['product_package_detail_id']);
                $table->dropColumn('product_package_detail_id');
            }
            if (Schema::hasColumn('product_subscriptions', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
        });
    }
};
