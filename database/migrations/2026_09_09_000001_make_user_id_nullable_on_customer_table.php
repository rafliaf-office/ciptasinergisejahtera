<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('customer') || !Schema::hasColumn('customer', 'user_id')) {
            return;
        }

        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'customer'
              AND COLUMN_NAME = 'user_id'
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        $hasTargetFk = false;
        foreach ($fks as $fk) {
            if ($fk->CONSTRAINT_NAME === 'FK_customer_8970798') {
                $hasTargetFk = true;
            } else {
                DB::statement("ALTER TABLE `customer` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            }
        }

        if ($hasTargetFk) {
            DB::statement("ALTER TABLE `customer` DROP FOREIGN KEY `FK_customer_8970798`");
        }

        DB::statement('ALTER TABLE `customer` MODIFY `user_id` INT NULL DEFAULT NULL');

        DB::statement("
            ALTER TABLE `customer`
            ADD CONSTRAINT `FK_customer_8970798`
            FOREIGN KEY (`user_id`)
            REFERENCES `users` (`user_id`)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('customer') || !Schema::hasColumn('customer', 'user_id')) {
            return;
        }

        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'customer'
              AND COLUMN_NAME = 'user_id'
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        foreach ($fks as $fk) {
            DB::statement("ALTER TABLE `customer` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
        }

        DB::statement('ALTER TABLE `customer` MODIFY `user_id` INT NULL DEFAULT NULL');
    }
};
