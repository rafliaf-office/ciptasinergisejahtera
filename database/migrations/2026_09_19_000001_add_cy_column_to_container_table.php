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
        if (Schema::hasTable('container')) {
            Schema::table('container', function (Blueprint $table) {
                if (!Schema::hasColumn('container', 'cy')) {
                    $table->string('cy')->default('inactive')->after('condition')->index('container_cy_index');
                }
            });

            if (Schema::hasColumn('container', 'status')) {
                try {
                    DB::statement("ALTER TABLE `container` MODIFY COLUMN `status` VARCHAR(50) NULL DEFAULT 'empty'");
                } catch (\Throwable $e) {
                    // Ignore if already modified
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('container') && Schema::hasColumn('container', 'cy')) {
            Schema::table('container', function (Blueprint $table) {
                $table->dropColumn('cy');
            });
        }
    }
};
