<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter enum column status on 'users' table to support active, inactive, banned, verify
        $tableName = 'users';
        if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'status')) {
            DB::statement("ALTER TABLE `{$tableName}` MODIFY COLUMN `status` ENUM('active', 'inactive', 'banned', 'verify') NOT NULL DEFAULT 'active'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = 'users';
        if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'status')) {
            DB::statement("ALTER TABLE `{$tableName}` MODIFY COLUMN `status` ENUM('verify', 'active', 'banned') NOT NULL DEFAULT 'active'");
        }
    }
};
