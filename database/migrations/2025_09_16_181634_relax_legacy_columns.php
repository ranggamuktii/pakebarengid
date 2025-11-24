<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("
            ALTER TABLE products
              MODIFY price INT NULL,
              MODIFY capacity INT NULL,
              MODIFY price_per_person INT NULL,
              MODIFY duration INT NULL
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("
            ALTER TABLE products
              MODIFY price INT NOT NULL,
              MODIFY capacity INT NOT NULL,
              MODIFY price_per_person INT NOT NULL,
              MODIFY duration INT NOT NULL
        ");
    }
};
