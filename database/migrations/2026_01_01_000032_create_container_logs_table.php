<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_logs')) {
            Schema::create('container_logs', function (Blueprint $table) {
                $table->integer('container_log_id', true);
                $table->integer('container_id')->nullable();
                $table->string('container_number', 50);
                $table->string('prefix', 10);
                $table->dateTime('tanggal');
                $table->string('status', 100);
                $table->string('user')->default('System');
                $table->text('catatan')->nullable();
                $table->string('depot')->nullable();
                $table->string('vendor')->nullable();
                $table->string('voyage')->nullable();
                $table->string('no_release', 100)->nullable();
                $table->string('activity_type', 50)->nullable();
                $table->json('extra_data')->nullable();
                $table->timestamps();

                $table->index('container_id', 'container_logs_container_id_index');
                $table->index('container_number', 'container_logs_container_number_index');
                $table->index('prefix', 'container_logs_prefix_index');
                $table->index('tanggal', 'container_logs_tanggal_index');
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

    public function down(): void
    {
        Schema::dropIfExists('container_logs');
    }
};
