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
        if (!Schema::hasTable('container_logs')) {
            Schema::create('container_logs', function (Blueprint $table) {
                $table->integer('container_log_id', true);
                $table->integer('container_id')->nullable()->index();
                $table->string('container_number', 50)->index();
                $table->string('prefix', 10)->index();
                $table->dateTime('tanggal')->index();
                $table->string('status', 100);
                $table->string('user', 255)->default('System');
                $table->text('catatan')->nullable();
                $table->string('depot', 255)->nullable();
                $table->string('vendor', 255)->nullable();
                $table->string('voyage', 255)->nullable();
                $table->string('no_release', 100)->nullable();
                $table->string('activity_type', 50)->nullable();
                $table->json('extra_data')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_logs',
            'container_id',
            'container',
            'container_id',
            'fk_container_logs_container_id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_logs');
    }
};
