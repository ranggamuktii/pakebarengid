<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_subscriptions', function (Blueprint $table) {
            if (! Schema::hasColumn('product_subscriptions', 'qris_url')) {
                $table->text('qris_url')->nullable()->after('snap_redirect_url');
            }

            if (! Schema::hasColumn('product_subscriptions', 'qris_actions')) {
                $table->json('qris_actions')->nullable()->after('qris_url');
            }

            if (! Schema::hasColumn('product_subscriptions', 'qris_expires_at')) {
                $table->timestamp('qris_expires_at')->nullable()->after('qris_actions');
            }
        });
    }

    public function down(): void
    {
        // Intentionally left blank to avoid dropping columns that may be used by other deployments.
    }
};
