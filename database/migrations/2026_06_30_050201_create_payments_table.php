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
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('container_id');
                $table->unsignedBigInteger('user_id');
                $table->string('activity_type');
                $table->decimal('amount', 12, 2);
                $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->index('container_id', 'payments_container_id_foreign');
                $table->index('user_id', 'payments_user_id_foreign');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
