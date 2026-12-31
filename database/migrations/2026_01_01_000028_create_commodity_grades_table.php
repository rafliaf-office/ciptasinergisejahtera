<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('commodity_grades')) {
            Schema::create('commodity_grades', function (Blueprint $table) {
                $table->unsignedInteger('commodity_id');
                $table->unsignedInteger('container_grade_id');

                $table->index('container_grade_id', 'commodity_grades_container_grade_id_index');
                $table->primary(['commodity_id', 'container_grade_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('commodity_grades');
    }
};
