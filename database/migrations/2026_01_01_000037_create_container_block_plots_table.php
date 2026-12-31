<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_block_plots')) {
            Schema::create('container_block_plots', function (Blueprint $table) {
                $table->integer('container_block_plot_id', true);
                $table->integer('container_block_id');
                $table->integer('vessel_id');
                $table->string('vessel_name', 150);
                $table->string('voyage_number', 50)->default('-');
                $table->string('shipment_number', 100)->nullable();
                $table->date('discharge_date')->nullable();
                $table->string('assigned_slots', 100)->default('Semua Slot / Row');
                $table->integer('target_teus')->default(40);
                $table->integer('current_teus')->default(0);
                $table->string('plot_status', 30)->default('Active');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_plots',
            'vessel_id',
            'vessel',
            'vessel_id',
            'FK_container_block_plots',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_plots',
            'container_block_id',
            'container_block',
            'container_block_id',
            'FK_container_block_plots_11223311',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_block_plots');
    }
};
