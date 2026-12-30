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
        // 1. Tabel Invoices / Faktur Tagihan
        if (!Schema::hasTable('invoices')) {
            Schema::create('invoices', function (Blueprint $table) {
                $table->id('invoice_id');
                $table->string('invoice_number')->unique();
                $table->integer('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('customer_code')->nullable();
                $table->unsignedBigInteger('contract_id')->nullable();
                $table->string('invoice_type')->default('all'); // 'container_storage', 'container_lolo', 'warehouse_storage', 'all', 'custom'
                $table->date('issue_date');
                $table->date('due_date');
                $table->string('status')->default('unpaid'); // 'unpaid', 'paid', 'overdue', 'cancelled', 'draft'
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('tax_rate', 5, 2)->default(11.00); // 11.00% or 12.00%
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->string('tax_mode')->default('exclude'); // 'exclude', 'include', 'exempt'
                $table->decimal('discount_amount', 15, 2)->default(0);
                $table->decimal('grand_total', 15, 2)->default(0);
                $table->decimal('paid_amount', 15, 2)->default(0);
                $table->dateTime('paid_at')->nullable();
                $table->string('payment_method')->nullable(); // 'Transfer BCA', 'Transfer Mandiri', 'Cash', 'Giro'
                $table->string('payment_reference')->nullable();
                $table->string('payment_terms')->default('Net 30');
                $table->text('notes')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->string('created_by')->nullable();
                $table->timestamps();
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

        // 2. Tabel Invoice Items / Rincian Tagihan
        if (!Schema::hasTable('invoice_items')) {
            Schema::create('invoice_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_id');
                $table->string('item_type')->default('container_storage'); // 'container_storage', 'container_lolo', 'warehouse_storage', 'handling', 'washing', 'repair', 'other'
                $table->string('reference_no')->nullable(); // Container number, Receipt no, DO no, Kargo batch
                $table->text('description');
                $table->string('size_type')->nullable(); // '20ft', '40ft', '45ft', 'Reefer', 'Ton', 'CBM', 'Pallet'
                $table->decimal('quantity', 12, 2)->default(1);
                $table->string('unit')->default('Unit'); // 'Unit', 'Hari', 'Ton', 'CBM', 'Box'
                $table->decimal('unit_price', 15, 2)->default(0);
                $table->integer('duration_days')->default(0);
                $table->integer('free_days')->default(0);
                $table->integer('billable_days')->default(0);
                $table->decimal('total_price', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'invoice_items',
            'invoice_id',
            'invoices',
            'invoice_id',
            'invoice_items_invoice_id_foreign',
            'CASCADE',
            null
        );

        // 3. Tabel Financial Transactions / Arus Kas & Biaya Beban Operasional (P&L)
        if (!Schema::hasTable('financial_transactions')) {
            Schema::create('financial_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_number')->unique();
                $table->string('transaction_type'); // 'income' (pemasukan), 'expense' (beban operasional)
                $table->string('category'); // 'Tagihan Storage', 'Tagihan LoLo', 'Tagihan Gudang', 'Bahan Bakar & Solar', 'Perawatan Reach Stacker', 'Upah TKBM', 'Listrik Reefer', 'Pajak', 'Operasional Kantor'
                $table->unsignedBigInteger('invoice_id')->nullable();
                $table->decimal('amount', 15, 2);
                $table->date('transaction_date');
                $table->string('payment_method')->nullable();
                $table->text('description')->nullable();
                $table->string('reference_number')->nullable();
                $table->string('pic_name')->nullable();
                $table->string('attachment_file')->nullable();
                $table->timestamps();
            });
        }

        // 4. Tabel Financial Settings / Pengaturan Pajak PPN & Akun Pembayaran
        if (!Schema::hasTable('financial_settings')) {
            Schema::create('financial_settings', function (Blueprint $table) {
                $table->id();
                $table->string('setting_key')->unique();
                $table->text('setting_value')->nullable();
                $table->string('setting_group')->default('tax'); // 'tax', 'company', 'bank', 'invoice'
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('financial_settings');
    }
};
