<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrationForeignKeyHelper
{
    /**
     * Dynamically align child column type to match the referenced parent column
     * before adding a foreign key constraint (prevents MySQL errno: 150).
     */
    public static function addForeignKey(
        string $table,
        string $column,
        string $referencedTable,
        string $referencedColumn,
        string $constraintName,
        ?string $onDelete = 'CASCADE',
        ?string $onUpdate = 'CASCADE'
    ): void {
        if (
            !Schema::hasTable($table) ||
            !Schema::hasColumn($table, $column) ||
            !Schema::hasTable($referencedTable) ||
            !Schema::hasColumn($referencedTable, $referencedColumn)
        ) {
            return;
        }

        // Skip if constraint name already exists on this table
        $existingByName = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND CONSTRAINT_NAME = ?
              AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ", [$table, $constraintName]);

        if (!empty($existingByName)) {
            return;
        }

        // Skip if an identical FK relationship already exists under any name
        $existingByRelation = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
              AND REFERENCED_TABLE_NAME = ?
              AND REFERENCED_COLUMN_NAME = ?
        ", [$table, $column, $referencedTable, $referencedColumn]);

        if (!empty($existingByRelation)) {
            return;
        }

        // Inspect exact COLUMN_TYPE of both parent and child columns
        $parentCol = DB::selectOne("
            SELECT COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
        ", [$referencedTable, $referencedColumn]);

        $childCol = DB::selectOne("
            SELECT COLUMN_TYPE, IS_NULLABLE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
        ", [$table, $column]);

        if (!$parentCol || !$childCol) {
            return;
        }

        $parentType = trim((string) $parentCol->COLUMN_TYPE);
        $childType = trim((string) $childCol->COLUMN_TYPE);

        if (strtolower($childType) !== strtolower($parentType)) {
            $nullClause = strtoupper((string) $childCol->IS_NULLABLE) === 'YES'
                ? 'NULL DEFAULT NULL'
                : 'NOT NULL';

            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` {$parentType} {$nullClause}");
        }

        $onDeleteClause = $onDelete !== null ? " ON DELETE {$onDelete}" : '';
        $onUpdateClause = $onUpdate !== null ? " ON UPDATE {$onUpdate}" : '';

        DB::statement("
            ALTER TABLE `{$table}`
            ADD CONSTRAINT `{$constraintName}`
            FOREIGN KEY (`{$column}`)
            REFERENCES `{$referencedTable}` (`{$referencedColumn}`){$onDeleteClause}{$onUpdateClause}
        ");
    }

    /**
     * Drop a foreign key constraint only if it exists on the given table.
     */
    public static function dropForeignKeyIfExists(string $table, string $constraintName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        $existing = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND CONSTRAINT_NAME = ?
              AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ", [$table, $constraintName]);

        if (!empty($existing)) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraintName}`");
        }
    }
}
