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
        // Pastikan tabel master `container` ada
        if (!Schema::hasTable('container')) {
            return;
        }

        // Helper untuk memeriksa keberadaan foreign key
        $fkExists = function (string $table, string $fkName): bool {
            $res = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND CONSTRAINT_NAME = ?
            ", [$table, $fkName]);

            return !empty($res);
        };

        // 1. Foreign Key: container_detail.container_id -> container.container_id
        if (Schema::hasTable('container_detail') && Schema::hasColumn('container_detail', 'container_id')) {
            // Bersihkan baris container_detail yatim (yang container_id-nya tidak ada di tabel container)
            DB::statement("
                DELETE FROM `container_detail`
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            if (!$fkExists('container_detail', 'fk_container_detail_container_id_1273819321')) {
                DB::statement("
                    ALTER TABLE `container_detail`
                    ADD CONSTRAINT `fk_container_detail_container_id_1273819321`
                    FOREIGN KEY (`container_id`)
                    REFERENCES `container` (`container_id`)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE;
                ");
            }
        }

        // 2. Foreign Key: container_logs.container_id -> container.container_id
        if (Schema::hasTable('container_logs') && Schema::hasColumn('container_logs', 'container_id')) {
            // Null-kan container_id yang tidak ada di tabel container agar tidak melanggar constraint
            DB::statement("
                UPDATE `container_logs`
                SET `container_id` = NULL
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            if (!$fkExists('container_logs', 'fk_container_logs_container_id')) {
                DB::statement("
                    ALTER TABLE `container_logs`
                    ADD CONSTRAINT `fk_container_logs_container_id`
                    FOREIGN KEY (`container_id`)
                    REFERENCES `container` (`container_id`)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE;
                ");
            }
        }

        // 3. Foreign Key: container_lolo.container_id -> container.container_id
        if (Schema::hasTable('container_lolo') && Schema::hasColumn('container_lolo', 'container_id')) {
            // Null-kan container_id yang tidak ada di tabel container agar tidak melanggar constraint
            DB::statement("
                UPDATE `container_lolo`
                SET `container_id` = NULL
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            if (!$fkExists('container_lolo', 'fk_container_lolo_container_id')) {
                DB::statement("
                    ALTER TABLE `container_lolo`
                    ADD CONSTRAINT `fk_container_lolo_container_id`
                    FOREIGN KEY (`container_id`)
                    REFERENCES `container` (`container_id`)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE;
                ");
            }
        }

        // 4. Foreign Key: container_trackings.container_id -> container.container_id
        if (Schema::hasTable('container_trackings') && Schema::hasColumn('container_trackings', 'container_id')) {
            // Null-kan container_id yang tidak ada di tabel container agar tidak melanggar constraint
            DB::statement("
                UPDATE `container_trackings`
                SET `container_id` = NULL
                WHERE `container_id` IS NOT NULL
                  AND `container_id` NOT IN (SELECT `container_id` FROM `container`)
            ");

            if (!$fkExists('container_trackings', 'fk_container_trackings_container_id')) {
                DB::statement("
                    ALTER TABLE `container_trackings`
                    ADD CONSTRAINT `fk_container_trackings_container_id`
                    FOREIGN KEY (`container_id`)
                    REFERENCES `container` (`container_id`)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE;
                ");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $dropFkIfExists = function (string $table, string $fkName) {
            if (!Schema::hasTable($table)) {
                return;
            }

            $res = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND CONSTRAINT_NAME = ?
            ", [$table, $fkName]);

            if (!empty($res)) {
                DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fkName}`;");
            }
        };

        $dropFkIfExists('container_detail', 'fk_container_detail_container_id_1273819321');
        $dropFkIfExists('container_logs', 'fk_container_logs_container_id');
        $dropFkIfExists('container_lolo', 'fk_container_lolo_container_id');
        $dropFkIfExists('container_trackings', 'fk_container_trackings_container_id');
    }
};
