<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->boolean('is_global')->default(true)->after('is_active');
            $table->boolean('is_featured')->default(false)->after('is_global');
            $table->string('feature_badge', 50)->nullable()->after('is_featured');
        });

        Schema::create('coupon_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['coupon_id', 'product_id']);
        });

        DB::table('coupons')
            ->select('id', 'product_id')
            ->whereNotNull('product_id')
            ->orderBy('id')
            ->lazy()
            ->each(function ($row) {
                $now = now();

                DB::table('coupon_product')->insert([
                    'coupon_id' => $row->id,
                    'product_id' => $row->product_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('coupons')->where('id', $row->id)->update(['is_global' => false]);
            });

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['product_id', 'only_sharing', 'only_private']);
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable()->after('value');
            $table->boolean('only_sharing')->default(false)->after('product_id');
            $table->boolean('only_private')->default(false)->after('only_sharing');
            $table->dropColumn(['feature_badge', 'is_featured', 'is_global']);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
        });

        Schema::dropIfExists('coupon_product');
    }
};
