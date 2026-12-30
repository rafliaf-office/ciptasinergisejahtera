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

        if (!Schema::hasTable('container_ownership')) {
            Schema::create('container_ownership', function (Blueprint $table) {
                $table->integer('container_ownership_id', true);
                $table->string('ownership_name')->nullable();
                $table->string('ownership_name_2')->nullable();
                $table->integer('customer_id');
                $table->dateTime('created_at')->nullable();
                $table->dateTime('updated_at')->nullable();

                $table->foreign('customer_id', 'FK_container_ownership')
                    ->references('customer_id')
                    ->on('customer')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }

        if (!Schema::hasTable('container_detail')) {
            Schema::create('container_detail', function (Blueprint $table) {
                $table->integer('container_detail_id', true);
                $table->integer('container_id');
                $table->integer('container_size_id')->nullable();
                $table->integer('container_ownership_id')->nullable();
                $table->integer('container_category_id')->nullable();
                $table->integer('container_grade_id')->nullable();
                $table->integer('container_mlo_id')->nullable();
                $table->string('yard')->nullable();
                $table->string('note')->nullable();
                $table->dateTime('created_at')->nullable();
                $table->dateTime('updated_at')->nullable();

                $table->foreign('container_category_id', 'FK_container_detail')
                    ->references('container_category_id')
                    ->on('container_categories')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('container_grade_id', 'FK_container_detail_1237198231')
                    ->references('container_grade_id')
                    ->on('container_grade')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('container_size_id', 'FK_container_detail_9090897756')
                    ->references('container_size_id')
                    ->on('container_size')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('container_ownership_id', 'FK_container_detail_128318972391')
                    ->references('container_ownership_id')
                    ->on('container_ownership')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('container_id', 'fk_container_detail_container_id_1273819321')
                    ->references('container_id')
                    ->on('container')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('container_mlo_id', 'FK_container_detail_mlo_2791831293')
                    ->references('mlo_id')
                    ->on('container_mlo')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('container_detail');
        Schema::dropIfExists('container_ownership');
        Schema::dropIfExists('container_mlo');
    }
};
