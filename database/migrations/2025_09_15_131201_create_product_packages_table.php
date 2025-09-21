<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_packages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->enum('type', ['patungan', 'private']);
            $t->boolean('is_enabled')->default(true);
            $t->boolean('is_default')->default(false);
            $t->integer('sort_order')->default(0);

            $t->integer('price_per_seat')->nullable();
            $t->integer('price_total')->nullable();
            $t->integer('seats')->nullable();

            $t->integer('duration_value');
            $t->enum('duration_unit', ['hour', 'day', 'week', 'month', 'cycle', 'lifetime']);

            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('product_packages');
    }
};
