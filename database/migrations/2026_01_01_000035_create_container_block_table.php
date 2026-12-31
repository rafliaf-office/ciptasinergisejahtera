<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_block')) {
            Schema::create('container_block', function (Blueprint $table) {
                $table->integer('container_block_id', true);
                $table->integer('container_yard_id');
                $table->string('block_code', 10);
                $table->string('name', 50);
                $table->string('category_type', 30)->default('EMPTY');
                $table->integer('slots')->default(4);
                $table->integer('rows')->default(6);
                $table->integer('ground_capacity')->default(24);
                $table->integer('max_tier')->default(4);
                $table->integer('total_capacity')->default(96);
                $table->string('color_theme', 30)->default('amber');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('is_fifo_active')->default(true);
                $table->string('fifo_rule_mode', 50)->default('DISCHARGE_DATE');
                $table->integer('fifo_priority_level')->default(1);
                $table->string('fifo_strictness', 30)->default('STRICT');
                $table->integer('fifo_buffer_tolerance')->default(0);
                $table->text('fifo_notes')->nullable();
                $table->timestamps();

                $table->unique('block_code', 'container_block_block_code_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block',
            'container_yard_id',
            'container_yard',
            'container_yard_id',
            'FK_container_block',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_block');
    }
};
