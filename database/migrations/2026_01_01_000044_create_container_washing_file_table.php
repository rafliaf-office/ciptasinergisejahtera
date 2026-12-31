<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_washing_file')) {
            Schema::create('container_washing_file', function (Blueprint $table) {
                $table->integer('container_washing_file_id', true);
                $table->integer('container_washing_id');
                $table->enum('stage', ['before', 'after', 'box']);
                $table->string('original_name')->nullable();
                $table->string('file_path')->nullable();
                $table->string('mime_type', 100)->nullable();
                $table->unsignedInteger('file_size')->nullable();
                $table->dateTime('created_at');
                $table->dateTime('updated_at');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_washing_file',
            'container_washing_id',
            'container_washing',
            'container_washing_id',
            'FK_container_washing_file',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_washing_file');
    }
};
