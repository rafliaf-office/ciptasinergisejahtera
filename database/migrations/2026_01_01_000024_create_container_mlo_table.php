<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_mlo')) {
            Schema::create('container_mlo', function (Blueprint $table) {
                $table->integer('mlo_id', true);
                $table->string('mlo_slug')->nullable();
                $table->string('mlo_name');
                $table->string('mlo_second_name')->nullable();
                $table->string('mlo_full_name')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('container_mlo');
    }
};
