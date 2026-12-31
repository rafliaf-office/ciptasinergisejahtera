<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_grade')) {
            Schema::create('container_grade', function (Blueprint $table) {
                $table->integer('container_grade_id', true);
                $table->string('container_grade_slug')->nullable();
                $table->string('container_grade_name')->nullable();
                $table->string('container_grade_second_name', 100)->nullable();
                $table->string('container_grade_code', 50);
                $table->string('badge_color', 50)->default('emerald');
                $table->text('criteria')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->integer('customer_id')->nullable();
                $table->timestamps();

                $table->unique('container_grade_code', 'container_grades_code_unique');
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

    public function down(): void
    {
        Schema::dropIfExists('container_grade');
    }
};
