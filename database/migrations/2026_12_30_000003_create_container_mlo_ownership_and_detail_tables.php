<?php

use App\Support\MigrationForeignKeyHelper;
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
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_ownership',
            'customer_id',
            'customer',
            'customer_id',
            'FK_container_ownership',
            'CASCADE',
            'CASCADE'
        );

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
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_detail',
            'container_category_id',
            'container_categories',
            'container_category_id',
            'FK_container_detail',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_detail',
            'container_grade_id',
            'container_grade',
            'container_grade_id',
            'FK_container_detail_1237198231',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_detail',
            'container_size_id',
            'container_size',
            'container_size_id',
            'FK_container_detail_9090897756',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_detail',
            'container_ownership_id',
            'container_ownership',
            'container_ownership_id',
            'FK_container_detail_128318972391',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_detail',
            'container_id',
            'container',
            'container_id',
            'fk_container_detail_container_id_1273819321',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_detail',
            'container_mlo_id',
            'container_mlo',
            'mlo_id',
            'FK_container_detail_mlo_2791831293',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_detail');
        Schema::dropIfExists('container_ownership');
        Schema::dropIfExists('container_mlo');
    }
};
