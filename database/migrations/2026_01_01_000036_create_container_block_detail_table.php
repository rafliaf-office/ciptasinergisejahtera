<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_block_detail')) {
            Schema::create('container_block_detail', function (Blueprint $table) {
                $table->integer('container_block_detail_id', true);
                $table->integer('container_block_id');
                $table->integer('container_id');
                $table->string('slot');
                $table->string('row');
                $table->string('tier');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_detail',
            'container_block_id',
            'container_block',
            'container_block_id',
            'FK_container_block_detail',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_detail',
            'container_id',
            'container',
            'container_id',
            'FK_container_block_detail_9898',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_block_detail');
    }
};
