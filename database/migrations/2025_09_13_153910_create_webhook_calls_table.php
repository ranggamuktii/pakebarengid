<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('webhook_calls', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 50)->index();
            $table->string('request_id', 64)->unique();
            $table->string('external_ref', 100)->nullable()->index();
            $table->string('signature')->nullable();
            $table->longText('payload');
            $table->timestamp('processed_at')->nullable();
            $table->string('result')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('webhook_calls');
    }
};
