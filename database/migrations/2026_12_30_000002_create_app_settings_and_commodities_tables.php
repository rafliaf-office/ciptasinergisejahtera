<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('app_settings')) {
            Schema::create('app_settings', function (Blueprint $table) {
                $table->increments('id');
                $table->string('key', 100)->unique('app_settings_key_unique');
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('commodity_types')) {
            Schema::create('commodity_types', function (Blueprint $table) {
                $table->integer('commodity_type_id', true);
                $table->string('code', 50)->unique('commodity_types_code_unique');
                $table->string('name', 120);
                $table->string('badge_color', 40)->default('primary');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('commodities')) {
            Schema::create('commodities', function (Blueprint $table) {
                $table->integer('commodity_id', true);
                $table->integer('customer_id')->nullable()->index('commodities_customer_id_index');
                $table->integer('commodity_type_id')->index('commodities_commodity_type_id_index');
                $table->integer('container_grade_id')->index('commodities_container_grade_id_index');
                $table->string('code', 60)->unique('commodities_code_unique');
                $table->string('name', 150);
                $table->string('grade_validation_mode', 20)->default('warning');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('commodity_grades')) {
            Schema::create('commodity_grades', function (Blueprint $table) {
                $table->unsignedInteger('commodity_id');
                $table->unsignedInteger('container_grade_id');

                $table->primary(['commodity_id', 'container_grade_id']);
                $table->index('container_grade_id', 'commodity_grades_container_grade_id_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('commodity_grades');
        Schema::dropIfExists('commodities');
        Schema::dropIfExists('commodity_types');
        Schema::dropIfExists('app_settings');
    }
};
