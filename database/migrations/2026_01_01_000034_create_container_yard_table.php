<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_yard')) {
            Schema::create('container_yard', function (Blueprint $table) {
                $table->integer('container_yard_id', true);
                $table->string('yard_code', 30);
                $table->string('name', 100);
                $table->string('block_range', 50)->default('Blok A s/d E');
                $table->string('container_type', 50)->default('EMPTY');
                $table->string('total_area_m2', 50)->nullable();
                $table->string('dimension_info', 100)->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique('yard_code', 'container_yard_yard_code_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('container_yard');
    }
};
