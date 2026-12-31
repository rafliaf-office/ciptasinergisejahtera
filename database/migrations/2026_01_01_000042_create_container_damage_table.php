<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_damage')) {
            Schema::create('container_damage', function (Blueprint $table) {
                $table->integer('container_damage_id', true);
                $table->integer('container_lolo_id');
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_damage',
            'container_lolo_id',
            'container_lolo',
            'lolo_id',
            'FK_container_damage_12311123',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_damage');
    }
};
