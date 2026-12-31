<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('warehouse_items')) {
            Schema::create('warehouse_items', function (Blueprint $table) {
                $table->bigIncrements('item_id');
                $table->string('sku');
                $table->string('name');
                $table->integer('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('category')->default('General Cargo');
                $table->string('unit')->default('Pcs');
                $table->decimal('quantity', 12, 2)->default(0.00);
                $table->decimal('min_stock', 12, 2)->default(10.00);
                $table->decimal('weight_per_unit_kg', 10, 2)->default(1.00);
                $table->decimal('volume_per_unit_cbm', 10, 4)->default(0.0100);
                $table->unsignedBigInteger('warehouse_id')->nullable();
                $table->unsignedBigInteger('warehouse_location_id')->nullable();
                $table->string('location_name')->nullable();
                $table->string('batch_number')->nullable();
                $table->date('received_date')->nullable();
                $table->date('expiry_date')->nullable();
                $table->decimal('unit_price', 14, 2)->default(0.00);
                $table->string('status')->default('In Stock');
                $table->string('barcode')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique('sku', 'warehouse_items_sku_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_items',
            'customer_id',
            'customer',
            'customer_id',
            'warehouse_items_customer_id_foreign',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_items',
            'warehouse_id',
            'warehouses',
            'warehouse_id',
            'warehouse_items_warehouse_id_foreign',
            'SET NULL',
            null
        );

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_items',
            'warehouse_location_id',
            'warehouse_locations',
            'location_id',
            'warehouse_items_warehouse_location_id_foreign',
            'SET NULL',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_items');
    }
};
