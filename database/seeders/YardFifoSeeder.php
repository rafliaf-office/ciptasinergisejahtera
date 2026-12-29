<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;
use App\Models\ContainerDetail;
use App\Models\ContainerReceiving;
use App\Models\ContainerBlock;
use App\Models\ContainerBlockPlot;
use App\Models\Customer;
use App\Models\Vessel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class YardFifoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Dapatkan Customer ICONLINE
        $customer = Customer::where('short_name', 'ICON')
            ->orWhere('name', 'like', '%ICON%')
            ->first();

        if (!$customer) {
            $customer = Customer::create([
                'name' => 'ICONLINE',
                'customer_code' => 'CUST-PTIN24',
                'short_name' => 'ICON',
                'email' => 'ops@iconline.co.id',
                'phone' => '031-3551234',
                'address' => 'Jl. Perak Timur No. 120, Surabaya',
                'status' => 'active',
            ]);
        }

        $customerId = $customer->customer_id;

        // 2. Pastikan Vessels terdaftar
        $vesselBravo = Vessel::firstOrCreate(
            ['vessel_name' => 'KM ICON Bravo'],
            [
                'customer_id' => $customerId,
                'call_sign' => 'PKIC2',
                'imo_number' => 'IMO 9512304',
                'flag' => 'Indonesia 🇮🇩',
                'vessel_type' => 'Container Ship',
                'capacity_teus' => '850 TEUs',
                'status' => 'Docked / Berthing',
                'route_service' => 'Surabaya - Sampit - Kumai',
            ]
        );

        $vesselCorintus = Vessel::firstOrCreate(
            ['vessel_name' => 'KM ICON Corintus'],
            [
                'customer_id' => $customerId,
                'call_sign' => 'PKIC3',
                'imo_number' => 'IMO 9642011',
                'flag' => 'Indonesia 🇮🇩',
                'vessel_type' => 'Container Ship (Feeder)',
                'capacity_teus' => '1,100 TEUs',
                'status' => 'Active / Sailing',
                'route_service' => 'Surabaya - Balikpapan',
            ]
        );

        // 3. Pastikan Plotting Blok di container_block_plots
        // Blok A: Depo A (Empty Stacking) -> Bongkaran Lama (KM ICON Bravo, 12 Oktober 2026)
        $blockA = ContainerBlock::where('block_code', 'A')->first();
        if ($blockA) {
            ContainerBlockPlot::updateOrInsert(
                [
                    'container_block_id' => $blockA->id,
                    'voyage_number' => 'VOY.2601',
                ],
                [
                    'vessel_id' => $vesselBravo->vessel_id ?? null,
                    'vessel_name' => 'KM ICON Bravo',
                    'shipment_number' => 'SHP/2026/10/012',
                    'discharge_date' => Carbon::parse('2026-10-12')->toDateString(),
                    'assigned_slots' => 'Slot 1 s/d Slot 3',
                    'target_teus' => 30,
                    'current_teus' => 5,
                    'plot_status' => 'Active',
                    'notes' => 'Bongkaran Lama Voyage 2601 (Tersedia sisa kontainer empty). WAJIB DIHABISKAN TERLEBIH DAHULU (Sistem FIFO).',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Blok B: Depo A (Empty Stacking) -> Bongkaran Baru (KM ICON Corintus, 22 Oktober 2026)
        $blockB = ContainerBlock::where('block_code', 'B')->first();
        if ($blockB) {
            ContainerBlockPlot::updateOrInsert(
                [
                    'container_block_id' => $blockB->id,
                    'voyage_number' => 'VOY.2608',
                ],
                [
                    'vessel_id' => $vesselCorintus->vessel_id ?? null,
                    'vessel_name' => 'KM ICON Corintus',
                    'shipment_number' => 'SHP/2026/10/081',
                    'discharge_date' => Carbon::parse('2026-10-22')->toDateString(),
                    'assigned_slots' => 'Slot 1 s/d Slot 4',
                    'target_teus' => 40,
                    'current_teus' => 5,
                    'plot_status' => 'Active',
                    'notes' => 'Bongkaran Baru Voyage 2608. Tidak boleh diambil sebelum tumpukan kontainer lama di Blok A selesai (FIFO Locked).',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 4. Seed Kontainer Empty untuk KAPAL LAMA: KM ICON Bravo (Bongkaran 12 Okt 2026, Blok A)
        $oldContainers = [
            ['num' => 'ICCU-1200111', 'size' => '20ft', 'grade' => 'Grade A', 'row' => '01', 'tier' => '1'],
            ['num' => 'ICCU-1200222', 'size' => '20ft', 'grade' => 'Grade A', 'row' => '02', 'tier' => '1'],
            ['num' => 'ICCU-1200333', 'size' => '40ft', 'grade' => 'Grade A', 'row' => '03', 'tier' => '1'],
            ['num' => 'ICCU-1200444', 'size' => '40ft', 'grade' => 'Grade B', 'row' => '04', 'tier' => '2'],
            ['num' => 'ICCU-1200555', 'size' => '20ft', 'grade' => 'Cargo Worthy', 'row' => '05', 'tier' => '2'],
        ];

        foreach ($oldContainers as $item) {
            $c = Container::updateOrCreate(
                ['container_number' => $item['num']],
                [
                    'customer_id' => $customerId,
                    'size' => $item['size'],
                    'status' => 'empty',
                    'condition' => 'available',
                    'cy' => 'active',
                    'ownership' => 'ICON',
                    'kepemilikan' => 'ICON',
                    'created_at' => Carbon::parse('2026-10-12 08:30:00'),
                    'updated_at' => Carbon::parse('2026-10-12 08:30:00'),
                ]
            );

            ContainerDetail::updateOrCreate(
                ['container_id' => $c->container_id],
                [
                    'yard' => 'Depo A',
                    'block' => 'Blok A',
                    'slot' => '1',
                    'row' => $item['row'],
                    'tier' => $item['tier'],
                    'grade' => $item['grade'],
                    'note' => 'Bongkaran Kapal Lama KM ICON Bravo (12 Okt 2026). Prioritas Pengambilan Empty (FIFO).',
                ]
            );

            // Buat record Receiving di container_lolo
            if (DB::getSchemaBuilder()->hasTable('container_lolo')) {
                ContainerReceiving::updateOrCreate(
                    ['container_number' => $item['num']],
                    [
                        'customer_id' => $customerId,
                        'container_id' => $c->container_id,
                        'tanggal' => '2026-10-12',
                        'shift' => 'Shift 1',
                        'customer_name' => $customer->name,
                        'seal' => 'SL-120981',
                        'size' => $item['size'],
                        'status' => 'Empty',
                        'grade' => $item['grade'],
                        'tonase' => '2.2 Ton',
                        'ro_number' => 'RO/2026/10/012',
                        'vessel' => 'KM ICON Bravo VOY.2601',
                        'jam_in_out' => '08:30 WIB',
                        'do_number' => '-',
                        'nomor_polisi' => 'B 9102 CSS',
                        'staff' => 'Admin Gate In',
                        'movement_type' => 'Receiving',
                        'block' => 'Blok A',
                        'row' => $item['row'],
                        'tier' => $item['tier'],
                        'group_box' => 'DRY',
                        'keterangan' => 'Receiving Bongkaran Kapal Lama KM ICON Bravo. Prioritas FIFO.',
                        'status_activity' => 'GATE IN',
                        'time_stamp' => '2026-10-12 08:30:00',
                        'stock_cy' => 'CY-1',
                        'harga_lolo' => '-',
                        'teus' => str_contains($item['size'], '40') ? '2.0' : '1.0',
                        'tanggal_tagihan' => '2026-10-12',
                        'bulan_tagihan' => 'October 2026',
                        'is_duplicate' => false,
                        'cycle_count' => 1,
                    ]
                );
            }
        }

        // 5. Seed Kontainer Empty untuk KAPAL BARU: KM ICON Corintus (Bongkaran 22 Okt 2026, Blok B)
        $newContainers = [
            ['num' => 'ICCU-2200111', 'size' => '20ft', 'grade' => 'Grade A', 'row' => '01', 'tier' => '1'],
            ['num' => 'ICCU-2200222', 'size' => '40ft', 'grade' => 'Grade A', 'row' => '02', 'tier' => '1'],
            ['num' => 'ICCU-2200333', 'size' => '40ft HC', 'grade' => 'Grade A', 'row' => '03', 'tier' => '1'],
            ['num' => 'ICCU-2200444', 'size' => '20ft', 'grade' => 'Grade B', 'row' => '04', 'tier' => '2'],
            ['num' => 'ICCU-2200555', 'size' => '40ft', 'grade' => 'Cargo Worthy', 'row' => '05', 'tier' => '2'],
        ];

        foreach ($newContainers as $item) {
            $c = Container::updateOrCreate(
                ['container_number' => $item['num']],
                [
                    'customer_id' => $customerId,
                    'size' => $item['size'],
                    'status' => 'empty',
                    'condition' => 'available',
                    'cy' => 'active',
                    'ownership' => 'ICON',
                    'kepemilikan' => 'ICON',
                    'created_at' => Carbon::parse('2026-10-22 14:15:00'),
                    'updated_at' => Carbon::parse('2026-10-22 14:15:00'),
                ]
            );

            ContainerDetail::updateOrCreate(
                ['container_id' => $c->container_id],
                [
                    'yard' => 'Depo A',
                    'block' => 'Blok B',
                    'slot' => '1',
                    'row' => $item['row'],
                    'tier' => $item['tier'],
                    'grade' => $item['grade'],
                    'note' => 'Bongkaran Kapal Baru KM ICON Corintus (22 Okt 2026). Terkunci FIFO sampai Blok A habis.',
                ]
            );

            // Buat record Receiving di container_lolo
            if (DB::getSchemaBuilder()->hasTable('container_lolo')) {
                ContainerReceiving::updateOrCreate(
                    ['container_number' => $item['num']],
                    [
                        'customer_id' => $customerId,
                        'container_id' => $c->container_id,
                        'tanggal' => '2026-10-22',
                        'shift' => 'Shift 2',
                        'customer_name' => $customer->name,
                        'seal' => 'SL-220944',
                        'size' => $item['size'],
                        'status' => 'Empty',
                        'grade' => $item['grade'],
                        'tonase' => '2.1 Ton',
                        'ro_number' => 'RO/2026/10/081',
                        'vessel' => 'KM ICON Corintus VOY.2608',
                        'jam_in_out' => '14:15 WIB',
                        'do_number' => '-',
                        'nomor_polisi' => 'B 9481 CSS',
                        'staff' => 'Admin Gate In',
                        'movement_type' => 'Receiving',
                        'block' => 'Blok B',
                        'row' => $item['row'],
                        'tier' => $item['tier'],
                        'group_box' => 'DRY',
                        'keterangan' => 'Receiving Bongkaran Kapal Baru KM ICON Corintus. FIFO Locked.',
                        'status_activity' => 'GATE IN',
                        'time_stamp' => '2026-10-22 14:15:00',
                        'stock_cy' => 'CY-1',
                        'harga_lolo' => '-',
                        'teus' => str_contains($item['size'], '40') ? '2.0' : '1.0',
                        'tanggal_tagihan' => '2026-10-22',
                        'bulan_tagihan' => 'October 2026',
                        'is_duplicate' => false,
                        'cycle_count' => 1,
                    ]
                );
            }
        }
    }
}
