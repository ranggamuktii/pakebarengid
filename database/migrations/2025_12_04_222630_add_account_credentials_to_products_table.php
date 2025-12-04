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
        Schema::table('products', function (Blueprint $table) {
            $table->string('account_email')->nullable()->after('enable_private');
            $table->string('account_password')->nullable()->after('account_email');
            $table->integer('max_devices')->default(1)->after('account_password');
            $table->text('additional_notes')->nullable()->after('max_devices');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['account_email', 'account_password', 'max_devices', 'additional_notes']);
        });
    }
};
