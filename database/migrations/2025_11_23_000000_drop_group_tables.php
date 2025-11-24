<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('group_participants')) {
            Schema::drop('group_participants');
        }

        if (Schema::hasTable('group_messages')) {
            Schema::drop('group_messages');
        }

        if (Schema::hasTable('subscription_groups')) {
            Schema::drop('subscription_groups');
        }
    }

    public function down(): void
    {
        // Tidak direstore karena fitur grup sudah dihapus permanen.
    }
};
