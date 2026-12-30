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
        // For MySQL: alter table customer so user_id is nullable
        if (Schema::hasTable('customer') && Schema::hasColumn('customer', 'user_id')) {
            // Check if foreign key constraint exists and adjust
            try {
                // Drop foreign key if exists
                Schema::table('customer', function (Blueprint $table) {
                    try {
                        $table->dropForeign(['user_id']);
                    } catch (\Throwable $e) {
                        // Ignore if FK name is different
                    }
                });
            } catch (\Throwable $e) {
                // Ignore
            }

            // Raw SQL or Schema builder to make user_id nullable
            try {
                DB::statement('ALTER TABLE `customer` MODIFY `user_id` INT NULL DEFAULT NULL');
            } catch (\Throwable $e) {
                Schema::table('customer', function (Blueprint $table) {
                    $table->integer('user_id')->nullable()->change();
                });
            }

            // Re-add foreign key matching actual database constraint
            try {
                Schema::table('customer', function (Blueprint $table) {
                    $table->foreign('user_id', 'customer_user_id_foreign')
                        ->references('user_id')
                        ->on('users')
                        ->onDelete('cascade')
                        ->onUpdate('cascade');
                });
            } catch (\Throwable $e) {
                // Ignore if constraint cannot be added
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('customer') && Schema::hasColumn('customer', 'user_id')) {
            try {
                Schema::table('customer', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
            } catch (\Throwable $e) {
                // Ignore
            }

            try {
                DB::statement('ALTER TABLE `customer` MODIFY `user_id` INT NOT NULL');
            } catch (\Throwable $e) {
                // Ignore
            }
        }
    }
};
