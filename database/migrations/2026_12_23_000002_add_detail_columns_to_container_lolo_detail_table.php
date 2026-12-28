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
            if (!Schema::hasColumn('container_lolo_detail', 'size')) {
                $table->string('size', 30)->nullable()->after('container_id');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'container_grade_id')) {
                $table->unsignedBigInteger('container_grade_id')->nullable()->after('size');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'container_ownership_id')) {
                $table->unsignedBigInteger('container_ownership_id')->nullable()->after('container_grade_id');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'container_category_id')) {
                $table->unsignedBigInteger('container_category_id')->nullable()->after('container_ownership_id');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'status')) {
                $table->string('status', 30)->nullable()->after('container_category_id');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'tonase')) {
                $table->string('tonase', 30)->nullable()->after('status');
            }
            if (!Schema::hasColumn('container_lolo_detail', 'seal')) {
                $table->string('seal', 100)->nullable()->after('tonase');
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
        foreach (['size', 'container_grade_id', 'container_ownership_id', 'container_category_id', 'status', 'tonase', 'seal'] as $col) {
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
