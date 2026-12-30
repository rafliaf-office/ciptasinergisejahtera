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
        // 1. Table: warehouses (Master Fasilitas Gudang)
        if (!Schema::hasTable('warehouses')) {
            Schema::create('warehouses', function (Blueprint $table) {
                $table->id('warehouse_id');
                $table->string('code')->unique(); // e.g., WH-01, WH-02, GUD-A
                $table->string('name'); // e.g., Gudang Utama Tanjung Perak
                $table->string('type')->default('General Cargo'); // 'General Cargo', 'Cold Storage', 'Bonded / Berikat', 'Hazardous', 'Open Yard Storage'
                $table->string('city')->nullable()->default('Surabaya');
                $table->text('address')->nullable();
                $table->decimal('total_area_m2', 12, 2)->default(1000.00); // Luas total m2
                $table->decimal('total_volume_cbm', 12, 2)->default(4000.00); // Kapasitas kubikasi CBM
                $table->integer('max_pallet_capacity')->default(500); // Kapasitas Pallet
                $table->string('pic_name')->nullable();
                $table->string('pic_phone')->nullable();
                $table->string('status')->default('Aktif'); // 'Aktif', 'Penuh', 'Maintenance', 'Nonaktif'
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. Table: warehouse_locations (Zona, Rak, Bay, Level & Slot Penyimpanan Gudang)
        if (!Schema::hasTable('warehouse_locations')) {
            Schema::create('warehouse_locations', function (Blueprint $table) {
                $table->id('location_id');
                $table->unsignedBigInteger('warehouse_id');
                $table->string('zone_code'); // e.g. Zone A, Zone B, Cold-1
                $table->string('rack_code'); // e.g. R-01, R-02
                $table->string('level_code')->default('L1'); // e.g. Level 1, Level 2, Level 3
                $table->string('bin_code')->nullable(); // e.g. A-01-01, B-03-02
                $table->string('slot_type')->default('Rack Pallet'); // 'Rack Pallet', 'Floor Space', 'Bulk / Curah', 'Shelving Box', 'Cold Room'
                $table->decimal('max_weight_kg', 10, 2)->default(2000.00); // Beban Maksimal (kg)
                $table->integer('capacity_pallet')->default(1); // Kapasitas Pallet
                $table->string('current_occupancy')->default('empty'); // 'empty', 'partial', 'full', 'maintenance'
                $table->string('status')->default('available'); // 'available', 'occupied', 'reserved', 'maintenance'
                $table->integer('customer_id')->nullable(); // Jika disewa/direservasi khusus oleh customer
                $table->text('notes')->nullable();
                $table->timestamps();

                if (Schema::hasTable('warehouses')) {
                    $table->foreign('warehouse_id')->references('warehouse_id')->on('warehouses')->onDelete('cascade');
                }
                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')->references('customer_id')->on('customer')->nullOnDelete();
                }
            });
        }

        // 3. Table: warehouse_items (Daftar Barang / Inventaris Gudang)
        if (!Schema::hasTable('warehouse_items')) {
            Schema::create('warehouse_items', function (Blueprint $table) {
                $table->id('item_id');
                $table->string('sku')->unique(); // e.g., BRG-2026-001 / SKU-88912
                $table->string('name'); // Nama Barang
                $table->integer('customer_id')->nullable(); // Relasi ke Customer Pemilik
                $table->string('customer_name')->nullable(); // Cache nama customer
                $table->string('category')->default('General Cargo'); // 'General Cargo', 'Automotive & Spareparts', 'Food & Agriculture', 'Chemical & Hazardous', 'Electronics & High Value', 'Textile & Garment', 'Construction Materials'
                $table->string('unit')->default('Pcs'); // 'Pcs', 'Box/Karton', 'Pallet', 'Ton', 'Sak/Bag', 'Drum/Barel', 'CBM', 'Roll'
                $table->decimal('quantity', 12, 2)->default(0.00); // Jumlah Stok Saat Ini
                $table->decimal('min_stock', 12, 2)->default(10.00); // Safety Stock Threshold
                $table->decimal('weight_per_unit_kg', 10, 2)->default(1.00); // Bobot satuan (kg)
                $table->decimal('volume_per_unit_cbm', 10, 4)->default(0.0100); // Volume satuan (CBM)
                $table->unsignedBigInteger('warehouse_id')->nullable(); // Gudang penyimpanan
                $table->unsignedBigInteger('warehouse_location_id')->nullable(); // Slot Rak lokasi spesifik
                $table->string('location_name')->nullable(); // e.g., Gudang A - Rak R1-02
                $table->string('batch_number')->nullable(); // No Batch / Lot
                $table->date('received_date')->nullable(); // Tanggal Masuk Pertama
                $table->date('expiry_date')->nullable(); // Tanggal Kadaluarsa jika ada
                $table->decimal('unit_price', 14, 2)->default(0.00); // Estimasi Nilai Satuan (Rp)
                $table->string('status')->default('In Stock'); // 'In Stock', 'Low Stock', 'Out of Stock', 'Quarantine', 'Reserved'
                $table->string('barcode')->nullable(); // Barcode code/string
                $table->text('notes')->nullable();
                $table->timestamps();

                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')->references('customer_id')->on('customer')->onDelete('cascade')->onUpdate('cascade');
                }
                if (Schema::hasTable('warehouses')) {
                    $table->foreign('warehouse_id')->references('warehouse_id')->on('warehouses')->nullOnDelete();
                }
                if (Schema::hasTable('warehouse_locations')) {
                    $table->foreign('warehouse_location_id')->references('location_id')->on('warehouse_locations')->nullOnDelete();
                }
            });
        }

        // 4. Table: warehouse_leases (Sewa Gudang / Warehouse Lease & Rental)
        if (!Schema::hasTable('warehouse_leases')) {
            Schema::create('warehouse_leases', function (Blueprint $table) {
                $table->id('lease_id');
                $table->string('lease_number')->unique(); // e.g., WH-LSE-2026-001
                $table->string('title')->nullable(); // Judul Perjanjian Sewa
                $table->integer('customer_id')->nullable(); // Relasi ke Customer
                $table->string('customer_name')->nullable();
                $table->unsignedBigInteger('warehouse_id')->nullable();
                $table->string('warehouse_name')->nullable();
                $table->string('zone_or_space_name')->nullable(); // e.g. "Blok A (Rak 1-5)", "Lantai 1 Sayap Barat", "Full Ruang Cold-01"
                $table->string('lease_type')->default('Per Meter Persegi (m²)'); // 'Per Meter Persegi (m²)', 'Per Pallet Slot', 'Per Ruangan / Blok', 'Per CBM / Kubikasi', 'Full Warehouse'
                $table->decimal('allocated_area_m2', 10, 2)->nullable(); // Luas disewa (m2)
                $table->integer('allocated_pallet_count')->nullable(); // Jumlah Pallet disewa
                $table->date('start_date');
                $table->date('end_date');
                $table->string('billing_period')->default('Bulanan'); // 'Bulanan', 'Triwulan', 'Semester', 'Tahunan', 'Harian'
                $table->decimal('rate_per_unit', 14, 2)->default(0.00); // Tarif per m2 / pallet / bulan
                $table->decimal('total_rate', 14, 2)->default(0.00); // Total Nilai Kontrak Sewa
                $table->decimal('deposit_amount', 14, 2)->default(0.00); // Uang Jaminan / Deposit
                $table->string('status')->default('Aktif'); // 'Aktif', 'Hampir Berakhir', 'Selesai', 'Dibatalkan', 'Draft'
                $table->string('payment_status')->default('Lunas'); // 'Lunas', 'Menunggu Pembayaran', 'Jatuh Tempo', 'Sebagian'
                $table->boolean('auto_renewal')->default(false);
                $table->string('pic_name')->nullable();
                $table->string('pic_phone')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')->references('customer_id')->on('customer')->onDelete('cascade')->onUpdate('cascade');
                }
                if (Schema::hasTable('warehouses')) {
                    $table->foreign('warehouse_id')->references('warehouse_id')->on('warehouses')->nullOnDelete();
                }
            });
        }

        // 5. Table: warehouse_movements (Mutasi / Penerimaan & Pengeluaran Barang Masuk & Keluar)
        if (!Schema::hasTable('warehouse_movements')) {
            Schema::create('warehouse_movements', function (Blueprint $table) {
                $table->id('movement_id');
                $table->string('movement_number')->unique(); // e.g. INB-2026-001 / OUT-2026-001
                $table->enum('type', ['inbound', 'outbound', 'transfer'])->default('inbound'); // inbound (Masuk), outbound (Keluar), transfer (Pindah Rak)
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
                $table->string('reference_no')->nullable(); // No Surat Jalan / DO / BL / Container No
                $table->string('driver_name')->nullable();
                $table->string('truck_number')->nullable();
                $table->dateTime('movement_date')->nullable();
                $table->string('pic_operator')->nullable();
                $table->string('status')->default('Completed'); // 'Completed', 'Pending', 'Cancelled'
                $table->text('notes')->nullable();
                $table->timestamps();

                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')->references('customer_id')->on('customer')->onDelete('cascade')->onUpdate('cascade');
                }
                if (Schema::hasTable('warehouses')) {
                    $table->foreign('warehouse_id')->references('warehouse_id')->on('warehouses')->nullOnDelete();
                }
                if (Schema::hasTable('warehouse_items')) {
                    $table->foreign('warehouse_item_id')->references('item_id')->on('warehouse_items')->nullOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_movements');
        Schema::dropIfExists('warehouse_leases');
        Schema::dropIfExists('warehouse_items');
        Schema::dropIfExists('warehouse_locations');
        Schema::dropIfExists('warehouses');
    }
};
