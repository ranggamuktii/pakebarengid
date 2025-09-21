<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->boolean('enable_patungan')->default(true)->after('is_popular');
            $t->boolean('enable_private')->default(true)->after('enable_patungan');
        });
    }
    public function down(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->dropColumn(['enable_patungan', 'enable_private']);
        });
    }
};
