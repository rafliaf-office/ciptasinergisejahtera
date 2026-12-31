<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_block_fifo_vessels')) {
            Schema::create('container_block_fifo_vessels', function (Blueprint $table) {
                $table->bigIncrements('container_block_fifo_vessel_id');
                $table->integer('container_block_id');
                $table->integer('vessel_id')->nullable();
                $table->string('vessel_name', 150);
                $table->string('voyage_number', 50)->nullable();
                $table->date('discharge_date')->nullable();
                $table->integer('fifo_order')->default(1);
                $table->string('strictness', 20)->default('STRICT');
                $table->boolean('is_active')->default(true);
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['container_block_id', 'is_active', 'fifo_order'], 'idx_cbfv_block_active_order');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_fifo_vessels',
            'container_block_id',
            'container_block',
            'container_block_id',
            'fk_cbfv_block',
            'CASCADE',
            null
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_fifo_vessels',
            'vessel_id',
            'vessel',
            'vessel_id',
            'fk_cbfv_vessel',
            'SET NULL',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_block_fifo_vessels');
    }
};
