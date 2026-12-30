<?php

use App\Support\MigrationForeignKeyHelper;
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
        if (!Schema::hasTable('container_categories')) {
            Schema::create('container_categories', function (Blueprint $table) {
                $table->integer('container_category_id', true);
                $table->string('container_category_slug')->nullable();
                $table->string('container_category_name');
                $table->string('container_category_second_name')->nullable();
                $table->string('container_category_code')->nullable()->unique('container_categories_code_unique');
                $table->string('container_category_type', 50)->default('general');
                $table->text('description')->nullable();
                $table->string('color', 50)->default('blue');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->integer('customer_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('container_grade')) {
            Schema::create('container_grade', function (Blueprint $table) {
                $table->integer('container_grade_id', true);
                $table->string('container_grade_slug')->nullable();
                $table->string('container_grade_name')->nullable();
                $table->string('container_grade_second_name', 100)->nullable();
                $table->string('container_grade_code', 50)->unique('container_grades_code_unique');
                $table->string('badge_color', 50)->default('emerald');
                $table->text('criteria')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->integer('customer_id')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_grade',
            'customer_id',
            'customer',
            'customer_id',
            'FK_container_grade',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_grade');
        Schema::dropIfExists('container_categories');
    }
};
