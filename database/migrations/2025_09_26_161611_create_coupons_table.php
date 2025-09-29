<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();             // kode kupon (case-insensitive di logic)
            $t->enum('type', ['percent', 'fixed']);    // jenis diskon
            $t->unsignedInteger('value');             // percent: 1..100, fixed: dalam rupiah
            $t->unsignedInteger('max_uses')->nullable();          // batas total penggunaan
            $t->unsignedInteger('max_uses_per_user')->nullable(); // batas per email pengguna
            $t->unsignedBigInteger('product_id')->nullable();     // null = global; isi = hanya produk tertentu
            $t->unsignedInteger('min_amount')->default(0);        // minimal subtotal agar valid
            $t->boolean('only_sharing')->default(false);          // batasi ke paket patungan
            $t->boolean('only_private')->default(false);          // batasi ke paket private
            $t->timestamp('starts_at')->nullable();
            $t->timestamp('ends_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('usage_count')->default(0);       // counter global
            $t->timestamps();
            $t->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            $t->index(['is_active', 'starts_at', 'ends_at']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
