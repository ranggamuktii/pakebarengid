<?php


use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_subscription_id')->constrained('product_subscriptions')->cascadeOnDelete();
            $table->string('provider', 50)->default('doku');
            $table->string('channel', 50)->nullable();
            $table->unsignedInteger('amount'); // in IDR smallest unit (rupiah)
            $table->char('currency', 3)->default('IDR');
            $table->string('status', 20)->default(PaymentStatus::PENDING->value)->index();
            $table->string('external_ref', 100)->nullable()->index(); // e.g. invoice/order id at gateway
            $table->string('request_id', 64)->unique(); // for DOKU signature/idempotency
            $table->string('signature')->nullable();
            $table->timestamp('expired_at')->nullable()->index();
            $table->timestamp('paid_at')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
