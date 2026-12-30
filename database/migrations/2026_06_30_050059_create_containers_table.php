<?php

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
        if (!Schema::hasTable('container')) {
            Schema::create('container', function (Blueprint $table) {
                $table->integer('container_id', true);
                $table->string('container_slug')->nullable();
                $table->string('container_number')->unique('containers_container_number_unique');
                $table->enum('condition', ['stuffing', 'stripping', 'available', 'depot out'])->nullable()->default('available');
                $table->string('cy')->default('inactive')->index('container_cy_index');
                $table->integer('customer_id');
                $table->dateTime('created_at')->nullable();
                $table->dateTime('updated_at')->nullable();

                $table->index('customer_id', 'FK_container');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('container');
    }
};
