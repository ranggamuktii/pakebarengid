<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return; // SQLite lacks MODIFY syntax; columns are already nullable in tests
        }

        DB::statement("
            ALTER TABLE product_packages
              MODIFY duration_value INT NULL,
              MODIFY duration_unit ENUM('hour','day','week','month','cycle','lifetime') NULL,
              MODIFY price_per_seat INT NULL,
              MODIFY price_total INT NULL,
              MODIFY seats INT NULL
        ");
    }
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return; // Nothing to roll back for SQLite shim
        }

        DB::statement("
            ALTER TABLE product_packages
              MODIFY duration_value INT NOT NULL,
              MODIFY duration_unit ENUM('hour','day','week','month','cycle','lifetime') NOT NULL,
              MODIFY price_per_seat INT NULL,
              MODIFY price_total INT NULL,
              MODIFY seats INT NULL
        ");
    }
};
