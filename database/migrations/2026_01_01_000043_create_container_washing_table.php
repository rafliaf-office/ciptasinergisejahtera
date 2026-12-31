<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_washing',
            'container_id',
            'container',
            'container_id',
            'FK_container_washing',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_washing',
            'pic_washing_id',
            'user_washing',
            'user_washing_id',
            'FK_container_washing_fk_2',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_washing');
    }
};
