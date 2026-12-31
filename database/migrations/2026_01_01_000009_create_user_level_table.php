<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_level')) {
            Schema::create('user_level', function (Blueprint $table) {
                $table->integer('user_level_id', true);
                $table->string('user_level_slug');
                $table->string('user_level_name');
                $table->string('user_level_code');
                $table->string('page');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_level');
    }
};
