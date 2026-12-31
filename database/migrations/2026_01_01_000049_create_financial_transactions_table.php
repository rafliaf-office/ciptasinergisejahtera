<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('financial_transactions')) {
            Schema::create('financial_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_number');
                $table->string('transaction_type');
                $table->string('category');
                $table->unsignedBigInteger('invoice_id')->nullable();
                $table->decimal('amount', 15, 2);
                $table->date('transaction_date');
                $table->string('payment_method')->nullable();
                $table->text('description')->nullable();
                $table->string('reference_number')->nullable();
                $table->string('pic_name')->nullable();
                $table->string('attachment_file')->nullable();
                $table->timestamps();

                $table->unique('transaction_number', 'financial_transactions_transaction_number_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
