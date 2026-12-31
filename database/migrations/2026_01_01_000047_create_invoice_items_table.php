<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('invoice_items')) {
            Schema::create('invoice_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_id');
                $table->string('item_type')->default('container_storage');
                $table->string('reference_no')->nullable();
                $table->text('description');
                $table->string('size_type')->nullable();
                $table->decimal('quantity', 12, 2)->default(1.00);
                $table->string('unit')->default('Unit');
                $table->decimal('unit_price', 15, 2)->default(0.00);
                $table->integer('duration_days')->default(0);
                $table->integer('free_days')->default(0);
                $table->integer('billable_days')->default(0);
                $table->decimal('total_price', 15, 2)->default(0.00);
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
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
