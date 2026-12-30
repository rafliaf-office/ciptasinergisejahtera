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
        if (!Schema::hasTable('container_size')) {
            Schema::create('container_size', function (Blueprint $table) {
                $table->integer('container_size_id', true);
                $table->string('code', 50)->unique('container_types_code_unique');
                $table->string('name', 100);
                $table->string('size_category', 50)->default('20ft');
                $table->string('iso_type_code', 50)->nullable();
                $table->decimal('teus', 4, 2)->default(1.00);
                $table->string('length_ft', 50)->nullable();
                $table->string('width_ft', 50)->nullable();
                $table->string('height_ft', 50)->nullable();
                $table->string('external_dimensions', 150)->nullable();
                $table->string('internal_dimensions', 150)->nullable();
                $table->string('door_opening', 150)->nullable();
                $table->string('max_gross_weight', 50)->nullable();
                $table->string('tare_weight', 50)->nullable();
                $table->decimal('tare_weight_ton', 6, 2)->nullable();
                $table->string('max_payload', 50)->nullable();
                $table->string('cubic_capacity_cbm', 50)->nullable();
                $table->text('cargo_suitability')->nullable();
                $table->text('handling_notes')->nullable();
                $table->text('description')->nullable();
                $table->string('badge_color', 50)->default('blue');
                $table->string('icon', 50)->default('fa-cube');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_size');
    }
};
