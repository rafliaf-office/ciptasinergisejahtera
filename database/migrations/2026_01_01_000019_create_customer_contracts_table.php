<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customer_contracts')) {
            Schema::create('customer_contracts', function (Blueprint $table) {
                $table->id();
                $table->string('contract_number');
                $table->string('title');
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('contract_type')->default('hybrid');
                $table->date('start_date');
                $table->date('end_date');
                $table->integer('duration_months')->nullable();
                $table->boolean('auto_renewal')->default(false);
                $table->string('status')->default('active');
                $table->string('payment_terms')->default('Net 30');
                $table->decimal('deposit_amount', 15, 2)->default(0.00);
                $table->decimal('credit_limit', 15, 2)->default(0.00);
                $table->integer('free_storage_days')->default(5);
                $table->string('billing_cycle')->default('Bulanan');
                $table->string('currency')->default('IDR');
                $table->string('pic_name')->nullable();
                $table->string('pic_contact')->nullable();
                $table->string('document_file')->nullable();
                $table->string('document_name')->nullable();
                $table->string('document_size')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->text('notes')->nullable();
                $table->json('rates_data')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_contracts');
    }
};
