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
        if (!Schema::hasTable('customer')) {
            Schema::create('customer', function (Blueprint $table) {
                $table->integer('customer_id', true);
                $table->integer('user_id')->nullable();
                $table->string('customer_code')->unique('customers_customer_code_unique');
                $table->string('name');
                $table->string('short_name')->nullable();
                $table->string('pic_name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('city')->nullable();
                $table->text('address')->nullable();
                $table->string('status')->default('Aktif');
                $table->string('contract_number')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'customer',
            'user_id',
            'users',
            'user_id',
            'FK_customer_8970798',
            'CASCADE',
            'CASCADE'
        );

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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        MigrationForeignKeyHelper::dropForeignKeyIfExists('container', 'FK_container');
        Schema::dropIfExists('customer');
    }
};
