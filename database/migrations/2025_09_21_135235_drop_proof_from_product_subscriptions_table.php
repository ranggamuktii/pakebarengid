<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('product_subscriptions', 'proof')) {
            // Aman untuk MySQL/MariaDB tanpa doctrine/dbal
            DB::statement('ALTER TABLE `product_subscriptions` DROP COLUMN `proof`');
            // Atau: Schema::table('product_subscriptions', fn (Blueprint $t) => $t->dropColumn('proof'));
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('product_subscriptions', 'proof')) {
            Schema::table('product_subscriptions', function (Blueprint $table) {
                // Recreate sebagai nullable agar rollback tidak error
                $table->string('proof', 255)->nullable()->after('customer_bank_account');
            });
        }
    }
};
