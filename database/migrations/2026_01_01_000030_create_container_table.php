<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container')) {
            Schema::create('container', function (Blueprint $table) {
                $table->integer('container_id', true);
                $table->string('container_slug')->nullable();
                $table->string('container_number');
                $table->enum('condition', ['stuffing', 'stripping', 'available', 'depot out'])->nullable()->default('available');
                $table->string('cy')->default('inactive');
                $table->integer('customer_id');
                $table->dateTime('created_at')->nullable();
                $table->dateTime('updated_at')->nullable();

                $table->index('cy', 'container_cy_index');
                $table->unique('container_number', 'containers_container_number_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container',
            'customer_id',
            'customer',
            'customer_id',
            'FK_container',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container');
    }
};
