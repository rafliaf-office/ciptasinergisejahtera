<?php

use App\Support\MigrationForeignKeyHelper;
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
        if (!Schema::hasTable('container')) {
            return;
        }

        // 1. Foreign Key: container_detail.container_id -> container.container_id
        if (Schema::hasTable('container_detail') && Schema::hasColumn('container_detail', 'container_id')) {
            DB::statement("
                DELETE FROM `container_detail`
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            MigrationForeignKeyHelper::addForeignKey(
                'container_detail',
                'container_id',
                'container',
                'container_id',
                'fk_container_detail_container_id_1273819321',
                'CASCADE',
                'CASCADE'
            );
        }

        // 2. Foreign Key: container_logs.container_id -> container.container_id
        if (Schema::hasTable('container_logs') && Schema::hasColumn('container_logs', 'container_id')) {
            DB::statement("
                UPDATE `container_logs`
                SET `container_id` = NULL
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            MigrationForeignKeyHelper::addForeignKey(
                'container_logs',
                'container_id',
                'container',
                'container_id',
                'fk_container_logs_container_id',
                'CASCADE',
                'CASCADE'
            );
        }

        // 3. Foreign Key: container_lolo.container_id -> container.container_id
        if (Schema::hasTable('container_lolo') && Schema::hasColumn('container_lolo', 'container_id')) {
            DB::statement("
                UPDATE `container_lolo`
                SET `container_id` = NULL
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            MigrationForeignKeyHelper::addForeignKey(
                'container_lolo',
                'container_id',
                'container',
                'container_id',
                'fk_container_lolo_container_id',
                'CASCADE',
                'CASCADE'
            );
        }

        // 4. Foreign Key: container_trackings.container_id -> container.container_id
        if (Schema::hasTable('container_trackings') && Schema::hasColumn('container_trackings', 'container_id')) {
            DB::statement("
                UPDATE `container_trackings`
                SET `container_id` = NULL
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            MigrationForeignKeyHelper::addForeignKey(
                'container_trackings',
                'container_id',
                'container',
                'container_id',
                'fk_container_trackings_container_id',
                'CASCADE',
                'CASCADE'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        MigrationForeignKeyHelper::dropForeignKeyIfExists('container_detail', 'fk_container_detail_container_id_1273819321');
        MigrationForeignKeyHelper::dropForeignKeyIfExists('container_logs', 'fk_container_logs_container_id');
        MigrationForeignKeyHelper::dropForeignKeyIfExists('container_lolo', 'fk_container_lolo_container_id');
        MigrationForeignKeyHelper::dropForeignKeyIfExists('container_trackings', 'fk_container_trackings_container_id');
    }
};
