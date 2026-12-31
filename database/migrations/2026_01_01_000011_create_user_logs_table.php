<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('user_logs');
    }
};
