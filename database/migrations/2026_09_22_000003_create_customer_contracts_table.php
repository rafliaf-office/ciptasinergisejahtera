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
        if (!Schema::hasTable('customer_contracts')) {
            Schema::create('customer_contracts', function (Blueprint $table) {
                $table->id('contract_id');
                $table->string('contract_number')->unique();
                $table->string('title');
                $table->unsignedInteger('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('contract_type')->default('hybrid'); // 'container', 'cargo', 'hybrid'
                $table->date('start_date');
                $table->date('end_date');
                $table->integer('duration_months')->nullable();
                $table->boolean('auto_renewal')->default(false);
                $table->string('status')->default('active'); // 'active', 'expiring_soon', 'expired', 'draft', 'terminated'
                $table->string('payment_terms')->default('Net 30'); // 'Net 14', 'Net 30', 'Cash in Advance', etc.
                $table->decimal('deposit_amount', 15, 2)->default(0);
                $table->decimal('credit_limit', 15, 2)->default(0);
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
                $table->json('rates_data')->nullable(); // JSON object for container and cargo rates breakdown
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_contracts');
    }
};
