<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->enum('sent_status', ['pending', 'sent'])->default('pending')->after('is_sent_to_customer');
            $table->timestamp('sent_at')->nullable()->after('sent_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->dropColumn(['sent_status', 'sent_at']);
        });
    }
};
