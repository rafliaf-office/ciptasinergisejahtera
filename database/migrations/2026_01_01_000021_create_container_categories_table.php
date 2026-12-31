<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_categories')) {
            Schema::create('container_categories', function (Blueprint $table) {
                $table->integer('container_category_id', true);
                $table->string('container_category_slug')->nullable();
                $table->string('container_category_name');
                $table->string('container_category_second_name')->nullable();
                $table->string('container_category_code')->nullable();
                $table->string('container_category_type', 50)->default('general');
                $table->text('description')->nullable();
                $table->string('color', 50)->default('blue');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->integer('customer_id');
                $table->timestamps();

                $table->unique('container_category_code', 'container_categories_code_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('container_categories');
    }
};
