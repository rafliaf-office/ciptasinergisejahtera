<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('commodities')) {
            Schema::create('commodities', function (Blueprint $table) {
                $table->integer('commodity_id', true);
                $table->integer('customer_id')->nullable();
                $table->integer('commodity_type_id');
                $table->integer('container_grade_id');
                $table->string('code', 60);
                $table->string('name', 150);
                $table->string('grade_validation_mode', 20)->default('warning');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique('code', 'commodities_code_unique');
                $table->index('commodity_type_id', 'commodities_commodity_type_id_index');
                $table->index('container_grade_id', 'commodities_container_grade_id_index');
                $table->index('customer_id', 'commodities_customer_id_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('commodities');
    }
};
