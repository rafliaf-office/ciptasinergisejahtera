<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('invoices')) {
            Schema::create('invoices', function (Blueprint $table) {
                $table->bigIncrements('invoice_id');
                $table->string('invoice_number');
                $table->integer('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('customer_code')->nullable();
                $table->unsignedBigInteger('contract_id')->nullable();
                $table->string('invoice_type')->default('all');
                $table->date('issue_date');
                $table->date('due_date');
                $table->string('status')->default('unpaid');
                $table->decimal('subtotal', 15, 2)->default(0.00);
                $table->decimal('tax_rate', 5, 2)->default(11.00);
                $table->decimal('tax_amount', 15, 2)->default(0.00);
                $table->string('tax_mode')->default('exclude');
                $table->decimal('discount_amount', 15, 2)->default(0.00);
                $table->decimal('grand_total', 15, 2)->default(0.00);
                $table->decimal('paid_amount', 15, 2)->default(0.00);
                $table->dateTime('paid_at')->nullable();
                $table->string('payment_method')->nullable();
                $table->string('payment_reference')->nullable();
                $table->string('payment_terms')->default('Net 30');
                $table->text('notes')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->string('created_by')->nullable();
                $table->timestamps();

                $table->unique('invoice_number', 'invoices_invoice_number_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'invoices',
            'customer_id',
            'customer',
            'customer_id',
            'FK_invoices_customer_2193811231',
            'CASCADE',
            'CASCADE'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
