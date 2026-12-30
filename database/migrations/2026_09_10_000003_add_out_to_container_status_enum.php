<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('container') && Schema::hasColumn('container', 'status')) {
            DB::statement("ALTER TABLE container MODIFY COLUMN status ENUM('empty', 'full', 'out') NULL DEFAULT 'empty'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('container') && Schema::hasColumn('container', 'status')) {
            DB::statement("ALTER TABLE container MODIFY COLUMN status ENUM('empty', 'full') NULL DEFAULT 'empty'");
        }
    }
};
