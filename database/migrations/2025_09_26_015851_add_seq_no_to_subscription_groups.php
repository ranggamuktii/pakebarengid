<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subscription_groups', function (Blueprint $table) {
            $table->unsignedInteger('seq_no')->nullable()->after('product_id');
            $table->unique(['product_id', 'seq_no']); // enforce per-product uniqueness
        });
    }
    public function down(): void
    {
        Schema::table('subscription_groups', function (Blueprint $table) {
            $table->dropUnique(['product_id', 'seq_no']);
            $table->dropColumn('seq_no');
        });
    }
};
