<?php

use App\Support\MigrationForeignKeyHelper;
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

        if (!Schema::hasTable('user_logs')) {
            Schema::create('user_logs', function (Blueprint $table) {
                $table->integer('user_log_id', true);
                $table->integer('user_id');
                $table->string('log_type')->nullable();
                $table->text('log_description')->nullable();
                $table->timestamp('created_at');
                $table->timestamp('updated_at');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'user_logs',
            'user_id',
            'users',
            'user_id',
            'FK_user_logs',
            'CASCADE',
            'CASCADE'
        );

        if (!Schema::hasTable('user_washing')) {
            Schema::create('user_washing', function (Blueprint $table) {
                $table->integer('user_washing_id', true);
                $table->integer('user_id');
                $table->dateTime('created_at');
                $table->dateTime('updated_at');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'user_washing',
            'user_id',
            'users',
            'user_id',
            'FK_user_washing',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('user_washing');
        Schema::dropIfExists('user_logs');
        Schema::dropIfExists('user_level');
    }
};
