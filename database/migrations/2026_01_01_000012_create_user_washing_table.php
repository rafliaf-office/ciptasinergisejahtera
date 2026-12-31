<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }
};
