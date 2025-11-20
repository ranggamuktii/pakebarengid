<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('id'); // sesuaikan posisinya bila perlu

            $table->index('booking_trx_id'); // bonus: sering dipakai lookup
        });
    }

    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropIndex(['booking_trx_id']);
        });
    }
};
