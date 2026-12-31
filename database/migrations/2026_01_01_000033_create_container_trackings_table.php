<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_trackings')) {
            Schema::create('container_trackings', function (Blueprint $table) {
                $table->integer('container_tracking_id', true);
                $table->integer('container_id')->nullable();
                $table->string('container_number', 50);
                $table->string('prefix', 10);
                $table->string('status', 100);
                $table->text('description');
                $table->dateTime('tracked_at');
                $table->string('depot')->nullable();
                $table->string('location')->nullable();
                $table->string('voyage')->nullable();
                $table->string('user')->nullable();
                $table->boolean('is_current')->default(false);
                $table->integer('step_order')->default(1);
                $table->json('extra_data')->nullable();
                $table->timestamps();

                $table->index('container_id', 'container_trackings_container_id_index');
                $table->index('container_number', 'container_trackings_container_number_index');
                $table->index('is_current', 'container_trackings_is_current_index');
                $table->index('prefix', 'container_trackings_prefix_index');
                $table->index('tracked_at', 'container_trackings_tracked_at_index');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_trackings',
            'container_id',
            'container',
            'container_id',
            'fk_container_trackings_container_id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_trackings');
    }
};
