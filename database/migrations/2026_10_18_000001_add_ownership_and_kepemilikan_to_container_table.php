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
        if (Schema::hasTable('container')) {
            Schema::table('container', function (Blueprint $table) {
                if (!Schema::hasColumn('container', 'ownership')) {
                    $table->string('ownership', 50)->nullable()->default('RENT')->after('size');
                }
                if (!Schema::hasColumn('container', 'kepemilikan')) {
                    $table->string('kepemilikan', 50)->nullable()->default('Free Use')->after('ownership');
                }
            });
        }

        if (Schema::hasTable('containers')) {
            Schema::table('containers', function (Blueprint $table) {
                if (!Schema::hasColumn('containers', 'ownership')) {
                    $table->string('ownership', 50)->nullable()->default('RENT')->after('size');
                }
                if (!Schema::hasColumn('containers', 'kepemilikan')) {
                    $table->string('kepemilikan', 50)->nullable()->default('Free Use')->after('ownership');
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
                if (Schema::hasColumn('container', 'kepemilikan')) {
                    $table->dropColumn('kepemilikan');
                }
                if (Schema::hasColumn('container', 'ownership')) {
                    $table->dropColumn('ownership');
                }
            });
        }

        if (Schema::hasTable('containers')) {
            Schema::table('containers', function (Blueprint $table) {
                if (Schema::hasColumn('containers', 'kepemilikan')) {
                    $table->dropColumn('kepemilikan');
                }
                if (Schema::hasColumn('containers', 'ownership')) {
                    $table->dropColumn('ownership');
                }
            });
        }
    }
};
