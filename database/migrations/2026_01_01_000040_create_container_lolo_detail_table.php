<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_lolo_detail')) {
            Schema::create('container_lolo_detail', function (Blueprint $table) {
                $table->integer('lolo_detail_id', true);
                $table->integer('lolo_id')->nullable();
                $table->integer('container_id')->nullable();
                $table->string('status')->nullable();
                $table->string('tonase')->nullable();
                $table->string('seal')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_lolo_detail',
            'container_id',
            'container',
            'container_id',
            'FK_container_lolo_detail_1237983712301',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_lolo_detail',
            'lolo_id',
            'container_lolo',
            'lolo_id',
            'FK_container_lolo_detail_21739132',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_lolo_detail');
    }
};
