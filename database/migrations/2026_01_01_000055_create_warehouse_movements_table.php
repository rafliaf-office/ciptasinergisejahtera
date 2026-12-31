<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('warehouse_movements')) {
            Schema::create('warehouse_movements', function (Blueprint $table) {
                $table->bigIncrements('movement_id');
                $table->string('movement_number');
                $table->enum('type', ['inbound', 'outbound', 'transfer'])->default('inbound');
                $table->integer('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->unsignedBigInteger('warehouse_item_id')->nullable();
                $table->string('item_name')->nullable();
                $table->string('sku')->nullable();
                $table->unsignedBigInteger('warehouse_id')->nullable();
                $table->string('location_from')->nullable();
                $table->string('location_to')->nullable();
                $table->decimal('quantity', 12, 2)->default(1.00);
                $table->string('unit')->default('Pcs');
                $table->string('reference_no')->nullable();
                $table->string('driver_name')->nullable();
                $table->string('truck_number')->nullable();
                $table->dateTime('movement_date')->nullable();
                $table->string('pic_operator')->nullable();
                $table->string('status')->default('Completed');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique('movement_number', 'warehouse_movements_movement_number_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_movements',
            'customer_id',
            'customer',
            'customer_id',
            'warehouse_movements_customer_id_foreign',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_movements',
            'warehouse_id',
            'warehouses',
            'warehouse_id',
            'warehouse_movements_warehouse_id_foreign',
            'SET NULL',
            null
        );

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_movements',
            'warehouse_item_id',
            'warehouse_items',
            'item_id',
            'warehouse_movements_warehouse_item_id_foreign',
            'SET NULL',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_movements');
    }
};
