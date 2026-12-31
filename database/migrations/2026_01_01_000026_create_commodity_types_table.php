<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('commodity_types')) {
            Schema::create('commodity_types', function (Blueprint $table) {
                $table->integer('commodity_type_id', true);
                $table->string('code', 50);
                $table->string('name', 120);
                $table->string('badge_color', 40)->default('primary');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->unique('code', 'commodity_types_code_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('commodity_types');
    }
};
