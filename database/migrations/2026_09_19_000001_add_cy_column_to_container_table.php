<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add 'cy' column to 'container' table if table exists
        if (Schema::hasTable('container')) {
            Schema::table('container', function (Blueprint $table) {
                if (!Schema::hasColumn('container', 'cy')) {
                    $table->string('cy', 50)->default('active')->after('condition')->index();
                }
            });

            // Modify status column on container table to VARCHAR(50) to support flexible statuses safely
            try {
                DB::statement("ALTER TABLE `container` MODIFY COLUMN `status` VARCHAR(50) NULL DEFAULT 'empty'");
            } catch (\Throwable $e) {
                // Ignore if already modified
            }
        }

        // 2. Also check if containers table (plural) exists and add cy
        if (Schema::hasTable('containers')) {
            Schema::table('containers', function (Blueprint $table) {
                if (!Schema::hasColumn('containers', 'cy')) {
                    $table->string('cy', 50)->default('active')->after('status')->index();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('container')) {
            Schema::table('container', function (Blueprint $table) {
                if (Schema::hasColumn('container', 'cy')) {
                    $table->dropColumn('cy');
                }
            });
        }

        if (Schema::hasTable('containers')) {
            Schema::table('containers', function (Blueprint $table) {
                if (Schema::hasColumn('containers', 'cy')) {
                    $table->dropColumn('cy');
                }
            });
        }
    }
};
