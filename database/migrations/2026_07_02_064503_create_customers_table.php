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
        if (!Schema::hasTable('customer')) {
            Schema::create('customer', function (Blueprint $table) {
                $table->integer('customer_id', true);
                // Menghubungkan ke tabel users (opsional/nullable jika customer belum memiliki akun login)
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

                $table->foreign('user_id', 'customer_user_id_foreign')
                    ->references('user_id')
                    ->on('users')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
