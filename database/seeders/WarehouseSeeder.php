<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\WarehouseLocation;
use App\Models\WarehouseItem;
use App\Models\WarehouseLease;
use App\Models\WarehouseMovement;
use App\Models\Customer;
use Carbon\Carbon;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Default Warehouses
        $warehousesData = [
            [
                'code' => 'WH-01',
                'name' => 'Gudang Utama Tanjung Perak',
                'type' => 'General Cargo',
                'city' => 'Surabaya',
                'address' => 'Jl. Prapat Kurung Selatan No. 8, Tanjung Perak, Surabaya',
                'total_area_m2' => 3500.00,
                'total_volume_cbm' => 14000.00,
                'max_pallet_capacity' => 1200,
                'pic_name' => 'Bambang Supriyanto',
                'pic_phone' => '+62 812-3344-5566',
                'status' => 'Aktif',
                'description' => 'Fasilitas pergudangan utama indoor dengan sistem rute forklift modern, racking 4 level, dan sistem sprinkler otomatis.',
            ],
            [
                'code' => 'WH-02',
                'name' => 'Gudang Berikat & Transit Delta',
                'type' => 'Bonded / Berikat',
                'city' => 'Surabaya',
                'address' => 'Kawasan Industri Rungkut / Margomulyo Indah Blok D-15, Surabaya',
                'total_area_m2' => 2200.00,
                'total_volume_cbm' => 8800.00,
                'max_pallet_capacity' => 800,
                'pic_name' => 'Ferry Handoko',
                'pic_phone' => '+62 813-9988-7711',
                'status' => 'Aktif',
                'description' => 'Gudang berikat dengan pengawasan bea cukai 24 jam untuk kargo impor/ekspor transshipment & konsolidasi LCL.',
            ],
            [
                'code' => 'WH-03',
                'name' => 'Gudang Cold Storage Arctic',
                'type' => 'Cold Storage',
                'city' => 'Surabaya',
                'address' => 'Kawasan Pelabuhan Kalimas Blok C-02, Surabaya',
                'total_area_m2' => 1200.00,
                'total_volume_cbm' => 4800.00,
                'max_pallet_capacity' => 450,
                'pic_name' => 'Dr. Ir. Aditya Pratama',
                'pic_phone' => '+62 811-2233-4455',
                'status' => 'Aktif',
                'description' => 'Gudang pendingin terkontrol temperatur (-20°C s/d +4°C) untuk komoditas hasil laut, daging beku, farmasi, dan produk perishable.',
            ],
            [
                'code' => 'WH-04',
                'name' => 'Open Yard Storage & Transit Block',
                'type' => 'Open Yard Storage',
                'city' => 'Surabaya',
                'address' => 'Yard Zone B, Depo Terminal Tanjung Perak',
                'total_area_m2' => 5000.00,
                'total_volume_cbm' => 20000.00,
                'max_pallet_capacity' => 2000,
                'pic_name' => 'Joko Santoso',
                'pic_phone' => '+62 822-4455-6677',
                'status' => 'Aktif',
                'description' => 'Lapangan terbuka beraspal heavy-duty untuk penyimpanan pipa baja, material konstruksi, alat berat, dan kargo curah kering berpelindung terpal.',
            ],
        ];

        $createdWarehouses = [];
        foreach ($warehousesData as $data) {
            $createdWarehouses[] = Warehouse::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        $wh1 = $createdWarehouses[0];
        $wh2 = $createdWarehouses[1];
        $wh3 = $createdWarehouses[2];
        $wh4 = $createdWarehouses[3];

        // 2. Create Racking & Storage Locations for WH-01 (Gudang Utama)
        $zones = ['A', 'B', 'C'];
        foreach ($zones as $zone) {
            for ($rack = 1; $rack <= 4; $rack++) {
                for ($lvl = 1; $lvl <= 3; $lvl++) {
                    $rackCode = sprintf('R-%02d', $rack);
                    $levelCode = 'L' . $lvl;
                    $binCode = sprintf('%s-%02d-%02d', $zone, $rack, $lvl);
                    
                    // Set variety of occupancies
                    $occupancies = ['empty', 'partial', 'full'];
                    $occ = ($rack == 1 && $lvl <= 2) ? 'full' : (($rack == 2) ? 'partial' : 'empty');
                    $status = ($rack == 4 && $lvl == 3) ? 'maintenance' : ($occ == 'full' ? 'occupied' : 'available');
                    
                    WarehouseLocation::updateOrCreate(
                        [
                            'warehouse_id' => $wh1->warehouse_id,
                            'zone_code' => 'Zone ' . $zone,
                            'rack_code' => $rackCode,
                            'level_code' => $levelCode,
                        ],
                        [
                            'bin_code' => $binCode,
                            'slot_type' => 'Rack Pallet',
                            'max_weight_kg' => 2500.00,
                            'capacity_pallet' => 2,
                            'current_occupancy' => $occ,
                            'status' => $status,
                            'notes' => 'Racking standar kapasitas 2.5 ton per bay',
                        ]
                    );
                }
            }
        }

        // Add Cold Storage Locations for WH-03
        for ($c = 1; $c <= 6; $c++) {
            WarehouseLocation::updateOrCreate(
                [
                    'warehouse_id' => $wh3->warehouse_id,
                    'zone_code' => 'Cold-Zone',
                    'rack_code' => sprintf('CR-%02d', $c),
                    'level_code' => 'L1',
                ],
                [
                    'bin_code' => sprintf('FREEZER-%02d', $c),
                    'slot_type' => 'Cold Room',
                    'max_weight_kg' => 4000.00,
                    'capacity_pallet' => 4,
                    'current_occupancy' => ($c <= 3) ? 'partial' : 'empty',
                    'status' => 'available',
                    'notes' => 'Suhu terjaga -18°C s/d -22°C',
                ]
            );
        }

        // 3. Fetch existing Customers from database
        $customers = Customer::all();
        if ($customers->isEmpty()) {
            return;
        }

        $c1 = $customers->get(0);
        $c2 = $customers->get(1) ?? $c1;
        $c3 = $customers->get(2) ?? $c1;
        $c4 = $customers->get(3) ?? $c2;

        // 4. Create Sample Warehouse Items (List Barang)
        $itemsData = [
            [
                'sku' => 'SKU-SMN-001',
                'name' => 'Semen Gresik Portland Composite 50kg',
                'customer_id' => $c1->customer_id,
                'customer_name' => $c1->name,
                'category' => 'Construction Materials',
                'unit' => 'Sak/Bag',
                'quantity' => 1200.00,
                'min_stock' => 200.00,
                'weight_per_unit_kg' => 50.00,
                'volume_per_unit_cbm' => 0.0450,
                'warehouse_id' => $wh1->warehouse_id,
                'location_name' => 'WH-01 - Zone A - R-01 - L1',
                'batch_number' => 'SG-2026-B091',
                'received_date' => Carbon::now()->subDays(15),
                'expiry_date' => Carbon::now()->addMonths(12),
                'unit_price' => 68000.00,
                'status' => 'In Stock',
                'barcode' => '8991234000012',
                'notes' => 'Palletized 40 sak/pallet. Disimpan pada ruang kering dan ventilasi teratur.',
            ],
            [
                'sku' => 'SKU-MKO-002',
                'name' => 'Biji Kopi Robusta Grade 1 Java Dampit',
                'customer_id' => $c2->customer_id,
                'customer_name' => $c2->name,
                'category' => 'Food & Agriculture',
                'unit' => 'Sak/Bag',
                'quantity' => 450.00,
                'min_stock' => 50.00,
                'weight_per_unit_kg' => 60.00,
                'volume_per_unit_cbm' => 0.0750,
                'warehouse_id' => $wh2->warehouse_id,
                'location_name' => 'WH-02 - Berikat Zone - R-02',
                'batch_number' => 'KOP-DMP-2026-03',
                'received_date' => Carbon::now()->subDays(8),
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 850000.00,
                'status' => 'In Stock',
                'barcode' => '8991234000029',
                'notes' => 'Kargo Ekspor Eropa, kelembaban terjaga max 12.5%. Bersertifikat FairTrade.',
            ],
            [
                'sku' => 'SKU-IKN-003',
                'name' => 'Fillet Tuna Sirip Kuning Beku (Yellowfin IQF)',
                'customer_id' => $c3->customer_id,
                'customer_name' => $c3->name,
                'category' => 'Food & Agriculture',
                'unit' => 'Box/Karton',
                'quantity' => 380.00,
                'min_stock' => 100.00,
                'weight_per_unit_kg' => 20.00,
                'volume_per_unit_cbm' => 0.0350,
                'warehouse_id' => $wh3->warehouse_id,
                'location_name' => 'WH-03 - Cold-Zone - CR-01',
                'batch_number' => 'TUNA-EXP-9921',
                'received_date' => Carbon::now()->subDays(5),
                'expiry_date' => Carbon::now()->addMonths(9),
                'unit_price' => 1750000.00,
                'status' => 'In Stock',
                'barcode' => '8991234000036',
                'notes' => 'Disimpan dalam suhu stabil -20°C. Siap kirim via Reefer Container.',
            ],
            [
                'sku' => 'SKU-SPR-004',
                'name' => 'Sparepart Marine Diesel Piston Ring Set 320mm',
                'customer_id' => $c1->customer_id,
                'customer_name' => $c1->name,
                'category' => 'Automotive & Spareparts',
                'unit' => 'Set',
                'quantity' => 24.00,
                'min_stock' => 30.00,
                'weight_per_unit_kg' => 18.50,
                'volume_per_unit_cbm' => 0.0200,
                'warehouse_id' => $wh1->warehouse_id,
                'location_name' => 'WH-01 - Zone B - R-01 - L2',
                'batch_number' => 'MAN-B&W-320',
                'received_date' => Carbon::now()->subDays(25),
                'expiry_date' => null,
                'unit_price' => 4500000.00,
                'status' => 'Low Stock',
                'barcode' => '8991234000043',
                'notes' => 'Komponen mesin kapal utama. Perlu reorder segera karena dibawah safety stock.',
            ],
            [
                'sku' => 'SKU-CHM-005',
                'name' => 'Caustic Soda Flakes 99% (NaOH High Purity)',
                'customer_id' => $c4->customer_id,
                'customer_name' => $c4->name,
                'category' => 'Chemical & Hazardous',
                'unit' => 'Sak/Bag',
                'quantity' => 600.00,
                'min_stock' => 100.00,
                'weight_per_unit_kg' => 25.00,
                'volume_per_unit_cbm' => 0.0280,
                'warehouse_id' => $wh2->warehouse_id,
                'location_name' => 'WH-02 - Hazmat Sec B',
                'batch_number' => 'CS-IND-2026-11',
                'received_date' => Carbon::now()->subDays(12),
                'expiry_date' => Carbon::now()->addMonths(24),
                'unit_price' => 285000.00,
                'status' => 'In Stock',
                'barcode' => '8991234000050',
                'notes' => 'Bahan kimia higroskopis. Wajib penanganan APD lengkap & dilarang kontak air.',
            ],
            [
                'sku' => 'SKU-ELC-006',
                'name' => 'Inverter Solar PV 10kW On-Grid Smart Hybrid',
                'customer_id' => $c2->customer_id,
                'customer_name' => $c2->name,
                'category' => 'Electronics & High Value',
                'unit' => 'Unit',
                'quantity' => 85.00,
                'min_stock' => 15.00,
                'weight_per_unit_kg' => 28.00,
                'volume_per_unit_cbm' => 0.0620,
                'warehouse_id' => $wh1->warehouse_id,
                'location_name' => 'WH-01 - Zone C - R-02 - L2',
                'batch_number' => 'HUA-SUN-10K-26',
                'received_date' => Carbon::now()->subDays(3),
                'expiry_date' => null,
                'unit_price' => 14200000.00,
                'status' => 'In Stock',
                'barcode' => '8991234000067',
                'notes' => 'Barang bernilai tinggi. Disimpan di zona ber-CCTV dan sensor gerak.',
            ],
            [
                'sku' => 'SKU-STL-007',
                'name' => 'Seamless Carbon Steel Pipe ASTM A106 Gr.B 8 Inch',
                'customer_id' => $c1->customer_id,
                'customer_name' => $c1->name,
                'category' => 'Construction Materials',
                'unit' => 'Batang/Pcs',
                'quantity' => 140.00,
                'min_stock' => 20.00,
                'weight_per_unit_kg' => 245.00,
                'volume_per_unit_cbm' => 0.3800,
                'warehouse_id' => $wh4->warehouse_id,
                'location_name' => 'WH-04 - Open Yard Block A',
                'batch_number' => 'PIPE-SCH40-2026',
                'received_date' => Carbon::now()->subDays(20),
                'expiry_date' => null,
                'unit_price' => 5200000.00,
                'status' => 'In Stock',
                'barcode' => '8991234000074',
                'notes' => 'Panjang 6 meter per batang, dilapis anti karat tar coating.',
            ],
        ];

        $createdItems = [];
        foreach ($itemsData as $item) {
            $createdItems[] = WarehouseItem::updateOrCreate(
                ['sku' => $item['sku']],
                $item
            );
        }

        // 5. Create Sample Warehouse Leases (Sewa Gudang)
        $leasesData = [
            [
                'lease_number' => 'WH-LSE-2026-001',
                'title' => 'Perjanjian Sewa Ruang Gudang Dedicated Logistik Meratus',
                'customer_id' => $c1->customer_id,
                'customer_name' => $c1->name,
                'warehouse_id' => $wh1->warehouse_id,
                'warehouse_name' => $wh1->name,
                'zone_or_space_name' => 'Gudang Utama - Sayap Timur Blok A1-A4 (500 m²)',
                'lease_type' => 'Per Meter Persegi (m²)',
                'allocated_area_m2' => 500.00,
                'allocated_pallet_count' => 250,
                'start_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(10)->format('Y-m-d'),
                'billing_period' => 'Bulanan',
                'rate_per_unit' => 65000.00, // Rp 65.000 / m2 / bulan
                'total_rate' => 390000000.00, // 500 * 65.000 * 12
                'deposit_amount' => 65000000.00,
                'status' => 'Aktif',
                'payment_status' => 'Lunas',
                'auto_renewal' => true,
                'pic_name' => $c1->pic_name ?? 'Budi Santoso',
                'pic_phone' => $c1->phone ?? '+62 812-9988-1122',
                'terms_and_conditions' => "1. Pembayaran sewa dilakukan setiap tanggal 5 awal bulan.\n2. Termasuk fasilitas penerangan, keamanan 24 jam & akses forklift operasional.\n3. Pemeliharaan kebersihan area sewa menjadi tanggung jawab bersama.",
                'notes' => 'Penyimpanan material suku cadang kapal dan konsolidasi general cargo.',
            ],
            [
                'lease_number' => 'WH-LSE-2026-002',
                'title' => 'Sewa Gudang Berikat Transshipment Samudera Indonesia',
                'customer_id' => $c2->customer_id,
                'customer_name' => $c2->name,
                'warehouse_id' => $wh2->warehouse_id,
                'warehouse_name' => $wh2->name,
                'zone_or_space_name' => 'Gudang Berikat Delta - Zona Ekspor B2 (350 m²)',
                'lease_type' => 'Per Meter Persegi (m²)',
                'allocated_area_m2' => 350.00,
                'allocated_pallet_count' => 180,
                'start_date' => Carbon::now()->subMonths(1)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(5)->format('Y-m-d'),
                'billing_period' => 'Bulanan',
                'rate_per_unit' => 75000.00,
                'total_rate' => 157500000.00,
                'deposit_amount' => 50000000.00,
                'status' => 'Aktif',
                'payment_status' => 'Lunas',
                'auto_renewal' => false,
                'pic_name' => $c2->pic_name ?? 'Rahmat Hidayat',
                'pic_phone' => $c2->phone ?? '+62 813-8877-6655',
                'terms_and_conditions' => 'Sewa fasilitas berikat untuk kargo komoditas ekspor kopi dan rempah nusantara.',
                'notes' => 'Dilengkapi sistem dehumidifier suhu ruang optimal.',
            ],
            [
                'lease_number' => 'WH-LSE-2026-003',
                'title' => 'Sewa Ruang Cold Storage Komoditas Perikanan & Hasil Laut',
                'customer_id' => $c3->customer_id,
                'customer_name' => $c3->name,
                'warehouse_id' => $wh3->warehouse_id,
                'warehouse_name' => $wh3->name,
                'zone_or_space_name' => 'Cold Storage Arctic - Chamber Freezer CR-01 & CR-02 (80 Pallet)',
                'lease_type' => 'Per Pallet Slot',
                'allocated_area_m2' => 160.00,
                'allocated_pallet_count' => 80,
                'start_date' => Carbon::now()->subMonths(3)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(12)->format('Y-m-d'), // Hampir Berakhir
                'billing_period' => 'Bulanan',
                'rate_per_unit' => 350000.00, // Rp 350.000 / pallet / bulan
                'total_rate' => 84000000.00,
                'deposit_amount' => 28000000.00,
                'status' => 'Aktif',
                'payment_status' => 'Menunggu Pembayaran',
                'auto_renewal' => true,
                'pic_name' => $c3->pic_name ?? 'Denny Prasetyo',
                'pic_phone' => $c3->phone ?? '+62 811-9922-3344',
                'terms_and_conditions' => 'Kontrak sewa ruang pendingin temperatur terkontrol -20°C.',
                'notes' => 'Peringatan: Masa sewa tersisa 12 hari lagi, proses perpanjangan telah dikirim ke pelanggan.',
            ],
        ];

        foreach ($leasesData as $lease) {
            WarehouseLease::updateOrCreate(
                ['lease_number' => $lease['lease_number']],
                $lease
            );
        }

        // 6. Create Sample Movements (Mutasi Masuk & Keluar)
        $movementsData = [
            [
                'movement_number' => 'INB-2026-0001',
                'type' => 'inbound',
                'customer_id' => $c1->customer_id,
                'customer_name' => $c1->name,
                'warehouse_item_id' => $createdItems[0]->item_id,
                'item_name' => $createdItems[0]->name,
                'sku' => $createdItems[0]->sku,
                'warehouse_id' => $wh1->warehouse_id,
                'location_from' => 'Pabrik Tuban',
                'location_to' => 'WH-01 - Zone A - R-01',
                'quantity' => 400.00,
                'unit' => 'Sak/Bag',
                'reference_no' => 'DO/SG/2026/08819',
                'driver_name' => 'Sutrisno',
                'truck_number' => 'L 9482 UT',
                'movement_date' => Carbon::now()->subDays(15),
                'pic_operator' => 'Agus Priyono',
                'status' => 'Completed',
                'notes' => 'Penerimaan kargo semen 10 pallet x 40 sak. Kondisi sak utuh dan kering sempurna.',
            ],
            [
                'movement_number' => 'INB-2026-0002',
                'type' => 'inbound',
                'customer_id' => $c3->customer_id,
                'customer_name' => $c3->name,
                'warehouse_item_id' => $createdItems[2]->item_id,
                'item_name' => $createdItems[2]->name,
                'sku' => $createdItems[2]->sku,
                'warehouse_id' => $wh3->warehouse_id,
                'location_from' => 'Pelabuhan Perikanan Banyuwangi',
                'location_to' => 'WH-03 - Cold-Zone - CR-01',
                'quantity' => 150.00,
                'unit' => 'Box/Karton',
                'reference_no' => 'GRN-COLD-2026-042',
                'driver_name' => 'Budi Raharjo',
                'truck_number' => 'N 8812 KT (Thermo King)',
                'movement_date' => Carbon::now()->subDays(5),
                'pic_operator' => 'Dedy Kusuma',
                'status' => 'Completed',
                'notes' => 'Suhu kargo saat diterima -19.4°C, lolos inspeksi QC cold chain.',
            ],
            [
                'movement_number' => 'OUT-2026-0001',
                'type' => 'outbound',
                'customer_id' => $c1->customer_id,
                'customer_name' => $c1->name,
                'warehouse_item_id' => $createdItems[3]->item_id,
                'item_name' => $createdItems[3]->name,
                'sku' => $createdItems[3]->sku,
                'warehouse_id' => $wh1->warehouse_id,
                'location_from' => 'WH-01 - Zone B - R-01',
                'location_to' => 'KM Meratus Kalabahi (Dermaga Jamrud)',
                'quantity' => 6.00,
                'unit' => 'Set',
                'reference_no' => 'SJ/CSS/2026/0312',
                'driver_name' => 'Wahyu Hidayat',
                'truck_number' => 'W 8192 UZ',
                'movement_date' => Carbon::now()->subDays(2),
                'pic_operator' => 'Agus Priyono',
                'status' => 'Completed',
                'notes' => 'Pengiriman mendesak sparepart overhaul kapal di dermaga Pelabuhan Tanjung Perak.',
            ],
        ];

        foreach ($movementsData as $m) {
            WarehouseMovement::updateOrCreate(
                ['movement_number' => $m['movement_number']],
                $m
            );
        }
    }
}
