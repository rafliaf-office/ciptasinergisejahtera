<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('container_lolo_detail')) {
            return;
        }

        Schema::table('container_lolo_detail', function (Blueprint $table) {
            if (!Schema::hasColumn('container_lolo_detail', 'status')) {
                $table->string('status', 255)->nullable()->after('container_id');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'tonase')) {
                $table->string('tonase', 255)->nullable()->after('status');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'seal')) {
                $table->string('seal', 255)->nullable()->after('tonase');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('container_lolo_detail')) {
            return;
        }

        $dropCols = [];
        foreach (['status', 'tonase', 'seal'] as $col) {
            if (Schema::hasColumn('container_lolo_detail', $col)) {
                $dropCols[] = $col;
            }
        }

        if (!empty($dropCols)) {
            Schema::table('container_lolo_detail', function (Blueprint $table) use ($dropCols) {
                $table->dropColumn($dropCols);
            });
        }
    }
};
