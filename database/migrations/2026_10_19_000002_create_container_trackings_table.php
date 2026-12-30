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
        if (!Schema::hasTable('container_trackings')) {
            Schema::create('container_trackings', function (Blueprint $table) {
                $table->integer('container_tracking_id', true);
                $table->integer('container_id')->nullable()->index();
                $table->string('container_number', 50)->index();
                $table->string('prefix', 10)->index();
                $table->string('status', 100);
                $table->text('description');
                $table->dateTime('tracked_at')->index();
                $table->string('depot', 255)->nullable();
                $table->string('location', 255)->nullable();
                $table->string('voyage', 255)->nullable();
                $table->string('user', 255)->nullable();
                $table->boolean('is_current')->default(false)->index();
                $table->integer('step_order')->default(1);
                $table->json('extra_data')->nullable();
                $table->timestamps();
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_trackings');
    }
};
