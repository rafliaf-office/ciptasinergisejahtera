<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_ownership')) {
            Schema::create('container_ownership', function (Blueprint $table) {
                $table->integer('container_ownership_id', true);
                $table->string('ownership_name')->nullable();
                $table->string('ownership_name_2')->nullable();
                $table->integer('customer_id');
                $table->dateTime('created_at')->nullable();
                $table->dateTime('updated_at')->nullable();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_ownership',
            'customer_id',
            'customer',
            'customer_id',
            'FK_container_ownership',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('container_ownership');
    }
};
