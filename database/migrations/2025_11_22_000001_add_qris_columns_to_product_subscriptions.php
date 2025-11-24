<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->text('qris_url')->nullable()->after('snap_redirect_url');
            $table->json('qris_actions')->nullable()->after('qris_url');
            $table->timestamp('qris_expires_at')->nullable()->after('qris_actions');
        });
    }

    public function down(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'qris_url',
                'qris_actions',
                'qris_expires_at',
            ]);
        });
    }
};
