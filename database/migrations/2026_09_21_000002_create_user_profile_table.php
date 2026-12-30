<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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

            // Ambil tipe data asli dari users.user_id
            $userColumn = DB::selectOne("
                SELECT COLUMN_TYPE
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'users'
                  AND COLUMN_NAME = 'user_id'
            ");

            if ($userColumn) {
                $columnType = $userColumn->COLUMN_TYPE;

                // Samakan tipe data user_profile.user_id dengan users.user_id
                DB::statement("ALTER TABLE `user_profile` MODIFY `user_id` {$columnType} NOT NULL");
            }

            // Tambahkan foreign key setelah tipe data dipastikan identik
            DB::statement("
                ALTER TABLE `user_profile`
                ADD CONSTRAINT `user_profile_user_id_foreign`
                FOREIGN KEY (`user_id`)
                REFERENCES `users` (`user_id`)
                ON DELETE CASCADE
                ON UPDATE CASCADE
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profile');
    }
};