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
        if (
            !Schema::hasTable('customer') ||
            !Schema::hasColumn('customer', 'user_id') ||
            !Schema::hasTable('users') ||
            !Schema::hasColumn('users', 'user_id')
        ) {
            return;
        }

        // 1. Ambil tipe data asli dari users.user_id (misal: int unsigned / bigint unsigned)
        $userColumn = DB::selectOne("
            SELECT COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'users'
              AND COLUMN_NAME = 'user_id'
        ");

        if (!$userColumn) {
            return;
        }

        $columnType = $userColumn->COLUMN_TYPE;

        // 2. Hapus semua foreign key lama di customer.user_id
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

        // 3. Ubah customer.user_id menjadi nullable dengan tipe data persis seperti users.user_id
        DB::statement("ALTER TABLE `customer` MODIFY `user_id` {$columnType} NULL DEFAULT NULL");

        // 4. Pasang kembali foreign key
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
    }
};