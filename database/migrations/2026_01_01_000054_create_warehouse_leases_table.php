<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('warehouse_leases')) {
            Schema::create('warehouse_leases', function (Blueprint $table) {
                $table->bigIncrements('lease_id');
                $table->string('lease_number');
                $table->string('title')->nullable();
                $table->integer('customer_id')->nullable();
                $table->string('customer_name')->nullable();
                $table->unsignedBigInteger('warehouse_id')->nullable();
                $table->string('warehouse_name')->nullable();
                $table->string('zone_or_space_name')->nullable();
                $table->string('lease_type')->default('Per Meter Persegi (m²)');
                $table->decimal('allocated_area_m2', 10, 2)->nullable();
                $table->integer('allocated_pallet_count')->nullable();
                $table->date('start_date');
                $table->date('end_date');
                $table->string('billing_period')->default('Bulanan');
                $table->decimal('rate_per_unit', 14, 2)->default(0.00);
                $table->decimal('total_rate', 14, 2)->default(0.00);
                $table->decimal('deposit_amount', 14, 2)->default(0.00);
                $table->string('status')->default('Aktif');
                $table->string('payment_status')->default('Lunas');
                $table->boolean('auto_renewal')->default(false);
                $table->string('pic_name')->nullable();
                $table->string('pic_phone')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique('lease_number', 'warehouse_leases_lease_number_unique');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_leases',
            'customer_id',
            'customer',
            'customer_id',
            'warehouse_leases_customer_id_foreign',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'warehouse_leases',
            'warehouse_id',
            'warehouses',
            'warehouse_id',
            'warehouse_leases_warehouse_id_foreign',
            'SET NULL',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_leases');
    }
};
