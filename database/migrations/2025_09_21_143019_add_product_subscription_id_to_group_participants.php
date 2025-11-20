<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('group_participants', function (Blueprint $t) {
            $t->unsignedBigInteger('product_subscription_id')->nullable()->after('subscription_group_id');
            $t->foreign('product_subscription_id')->references('id')->on('product_subscriptions')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('group_participants', function (Blueprint $t) {
            $t->dropForeign(['product_subscription_id']);
            $t->dropColumn('product_subscription_id');
        });
    }
};
