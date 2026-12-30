<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('user_profile')) {
            Schema::create('user_profile', function (Blueprint $table) {
                $table->integer('user_profile_id', true);
                $table->integer('user_id');
                $table->integer('user_level_id');
                $table->string('avatar')->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('job_title', 100)->nullable();
                $table->string('department', 100)->nullable();
                $table->text('address')->nullable();
                $table->text('bio')->nullable();
                $table->enum('gender', ['male', 'female', 'other'])->nullable();
                $table->date('birth_date')->nullable();
                $table->timestamps();

                $table->unique('user_id', 'user_profile_user_id_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'user_profile',
            'user_id',
            'users',
            'user_id',
            'FK_user_profile_99753211',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profile');
    }
};
