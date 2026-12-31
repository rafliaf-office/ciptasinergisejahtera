<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('warehouse_locations')) {
            Schema::create('warehouse_locations', function (Blueprint $table) {
                $table->bigIncrements('location_id');
                $table->unsignedBigInteger('warehouse_id');
                $table->string('zone_code');
                $table->string('rack_code');
                $table->string('level_code')->default('L1');
                $table->string('bin_code')->nullable();
                $table->string('slot_type')->default('Rack Pallet');
                $table->decimal('max_weight_kg', 10, 2)->default(2000.00);
                $table->integer('capacity_pallet')->default(1);
                $table->string('current_occupancy')->default('empty');
                $table->string('status')->default('available');
                $table->integer('customer_id')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_locations',
            'customer_id',
            'customer',
            'customer_id',
            'warehouse_locations_customer_id_foreign',
            'SET NULL',
            null
        );

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_locations',
            'warehouse_id',
            'warehouses',
            'warehouse_id',
            'warehouse_locations_warehouse_id_foreign',
            'CASCADE',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_locations');
    }
};
