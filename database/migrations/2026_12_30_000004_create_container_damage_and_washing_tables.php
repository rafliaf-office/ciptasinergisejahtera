<?php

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

                $table->foreign('container_lolo_id', 'FK_container_damage_12311123')
                    ->references('lolo_id')
                    ->on('container_lolo')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }

        if (!Schema::hasTable('container_washing')) {
            Schema::create('container_washing', function (Blueprint $table) {
                $table->integer('container_washing_id', true);
                $table->integer('container_id');
                $table->integer('pic_washing_id');
                $table->string('type_washing')->nullable();
                $table->string('type_cleaning')->nullable();
                $table->dateTime('washing_date')->nullable();
                $table->dateTime('created_at');
                $table->dateTime('updated_at');

                $table->foreign('container_id', 'FK_container_washing')
                    ->references('container_id')
                    ->on('container')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('pic_washing_id', 'FK_container_washing_fk_2')
                    ->references('user_washing_id')
                    ->on('user_washing')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }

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

                $table->foreign('container_washing_id', 'FK_container_washing_file')
                    ->references('container_washing_id')
                    ->on('container_washing')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('container_washing_file');
        Schema::dropIfExists('container_washing');
        Schema::dropIfExists('container_damage');
    }
};
