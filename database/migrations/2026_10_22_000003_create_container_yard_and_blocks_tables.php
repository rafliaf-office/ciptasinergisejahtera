<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create container_yard table
        if (!Schema::hasTable('container_yard')) {
            Schema::create('container_yard', function (Blueprint $table) {
                $table->id();
                $table->string('yard_code', 30)->unique();
                $table->string('name', 100);
                $table->string('block_range', 50)->default('Blok A s/d E');
                $table->string('container_type', 50)->default('EMPTY');
                $table->string('total_area_m2', 50)->nullable();
                $table->string('dimension_info', 100)->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Create container_block table with FK to container_yard
        if (!Schema::hasTable('container_block')) {
            Schema::create('container_block', function (Blueprint $table) {
                $table->id();
                $table->foreignId('container_yard_id')->constrained('container_yard')->onDelete('cascade');
                $table->string('block_code', 10)->unique();
                $table->string('name', 50);
                $table->string('category_type', 30)->default('EMPTY'); // EMPTY, FULL, MIXED
                $table->integer('slots')->default(4); // Kolom / Slot
                $table->integer('rows')->default(6);  // Baris / Row
                $table->integer('ground_capacity')->default(24); // Ground footprint box count
                $table->integer('max_tier')->default(4); // Default 4 Tier sesuai layout
                $table->integer('total_capacity')->default(96); // Total box capacity
                $table->string('color_theme', 30)->default('amber'); // amber / blue / indigo
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 3. Create container_block_plots table for vessel shipment discharge allocation
        if (!Schema::hasTable('container_block_plots')) {
            Schema::create('container_block_plots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('container_block_id')->constrained('container_block')->onDelete('cascade');
                $table->unsignedBigInteger('vessel_id')->nullable();
                $table->string('vessel_name', 150);
                $table->string('voyage_number', 50)->default('-');
                $table->string('shipment_number', 100)->nullable();
                $table->date('discharge_date')->nullable();
                $table->string('assigned_slots', 100)->default('Semua Slot / Row');
                $table->integer('target_teus')->default(40);
                $table->integer('current_teus')->default(0);
                $table->string('plot_status', 30)->default('Active'); // Planning, Active, Full, Completed
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 4. Seed container_yard (Depo A & Depo B)
        $now = now();
        DB::table('container_yard')->updateOrInsert(
            ['yard_code' => 'DEPO_A'],
            [
                'name' => 'Depo A',
                'block_range' => 'Blok A s/d E',
                'container_type' => 'EMPTY',
                'total_area_m2' => '4,920 m²',
                'dimension_info' => '60.0 Meter × 82.0 Meter',
                'description' => 'Area Depo A sisi barat khusus penumpukan Empty Container (Blok A sampai Blok E) dengan kapasitas stacking Tier 1 s/d Tier 4.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $depoA = DB::table('container_yard')->where('yard_code', 'DEPO_A')->first();

        DB::table('container_yard')->updateOrInsert(
            ['yard_code' => 'DEPO_B'],
            [
                'name' => 'Depo B',
                'block_range' => 'Blok F s/d J',
                'container_type' => 'FULL & EMPTY',
                'total_area_m2' => '3,850 m²',
                'dimension_info' => '102.0 Meter × 29.0 Meter',
                'description' => 'Area Depo B sisi timur & gudang melayani Full Container (Blok F, G, H) dan Empty Container (Blok I, J) dengan jalur ke Gate Mirah.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $depoB = DB::table('container_yard')->where('yard_code', 'DEPO_B')->first();

        // 5. Seed container_block:
        // Depo A: Blok A sampai E (Orange / EMPTY)
        // Depo B: Blok F sampai J (F, G, H = Blue/FULL; I, J = Orange/EMPTY)
        $blocks = [
            // DEPO A (A s/d E)
            [
                'container_yard_id' => $depoA->id,
                'block_code' => 'A',
                'name' => 'Blok A',
                'category_type' => 'EMPTY',
                'slots' => 3,
                'rows' => 6,
                'ground_capacity' => 18,
                'max_tier' => 4,
                'total_capacity' => 18 * 4, // 72 Box
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok A Stacking Empty Container vertikal timur (3 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoA->id,
                'block_code' => 'B',
                'name' => 'Blok B',
                'category_type' => 'EMPTY',
                'slots' => 7,
                'rows' => 4,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 24 * 4, // 96 Box
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok B Stacking Empty Container horizontal utara 60.0 Meter (24 Box Ground, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoA->id,
                'block_code' => 'C',
                'name' => 'Blok C',
                'category_type' => 'EMPTY',
                'slots' => 3,
                'rows' => 12,
                'ground_capacity' => 36,
                'max_tier' => 4,
                'total_capacity' => 36 * 4, // 144 Box
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok C Stacking Empty Container lajur barat 82.0 Meter (3 Slot × 12 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoA->id,
                'block_code' => 'D',
                'name' => 'Blok D',
                'category_type' => 'EMPTY',
                'slots' => 4,
                'rows' => 4,
                'ground_capacity' => 12,
                'max_tier' => 4,
                'total_capacity' => 12 * 4, // 48 Box
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok D Stacking Empty Container dekat area shifting 33.0 Meter (12 Box Ground, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoA->id,
                'block_code' => 'E',
                'name' => 'Blok E',
                'category_type' => 'EMPTY',
                'slots' => 3,
                'rows' => 6,
                'ground_capacity' => 18,
                'max_tier' => 4,
                'total_capacity' => 18 * 4, // 72 Box (E1 = 6 box + E2 = 12 box)
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok E (E1 & E2) Stacking Empty Container selatan 28.0 Meter (18 Box Ground, 4 Tier)',
            ],

            // DEPO B (F s/d J)
            [
                'container_yard_id' => $depoB->id,
                'block_code' => 'F',
                'name' => 'Blok F',
                'category_type' => 'FULL',
                'slots' => 8,
                'rows' => 6,
                'ground_capacity' => 46,
                'max_tier' => 4,
                'total_capacity' => 46 * 4, // 184 Box
                'color_theme' => 'blue',
                'description' => 'Depo B - Blok F Stacking Full Container barat dekat kejaksaan (46 Box Ground, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoB->id,
                'block_code' => 'G',
                'name' => 'Blok G',
                'category_type' => 'FULL',
                'slots' => 5,
                'rows' => 6,
                'ground_capacity' => 30,
                'max_tier' => 4,
                'total_capacity' => 30 * 4, // 120 Box (G1 = 18 box + G2 = 12 box)
                'color_theme' => 'blue',
                'description' => 'Depo B - Blok G (G1 & G2) Stacking Full Container dekat kantor (30 Box Ground, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoB->id,
                'block_code' => 'H',
                'name' => 'Blok H',
                'category_type' => 'FULL',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 24 * 4, // 96 Box
                'color_theme' => 'blue',
                'description' => 'Depo B - Blok H Stacking Full Container dekat area stuffing & gudang (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoB->id,
                'block_code' => 'I',
                'name' => 'Blok I',
                'category_type' => 'EMPTY',
                'slots' => 3,
                'rows' => 4,
                'ground_capacity' => 12,
                'max_tier' => 4,
                'total_capacity' => 12 * 4, // 48 Box
                'color_theme' => 'amber',
                'description' => 'Depo B - Blok I Stacking Empty Container dekat washing repair (3 Slot × 4 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoB->id,
                'block_code' => 'J',
                'name' => 'Blok J',
                'category_type' => 'EMPTY',
                'slots' => 10,
                'rows' => 4,
                'ground_capacity' => 40,
                'max_tier' => 4,
                'total_capacity' => 40 * 4, // 160 Box
                'color_theme' => 'amber',
                'description' => 'Depo B - Blok J Stacking Empty Container jalur 102.0 Meter menuju Gate Mirah (10 Slot × 4 Row, 4 Tier)',
            ],
        ];

        foreach ($blocks as $b) {
            DB::table('container_block')->updateOrInsert(
                ['block_code' => $b['block_code']],
                array_merge($b, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 6. Seed initial realistic shipment plots (Plotting Bongkaran Kapal)
        $blockF = DB::table('container_block')->where('block_code', 'F')->first();
        if ($blockF) {
            // Plot Bongkaran Baru
            DB::table('container_block_plots')->updateOrInsert(
                [
                    'container_block_id' => $blockF->id,
                    'voyage_number' => 'VOY.2608',
                ],
                [
                    'vessel_name' => 'KM ICON Corintus',
                    'shipment_number' => 'SHP/2026/10/081',
                    'discharge_date' => now()->toDateString(),
                    'assigned_slots' => 'Slot 1 s/d Slot 4',
                    'target_teus' => 60,
                    'current_teus' => 32,
                    'plot_status' => 'Active',
                    'notes' => 'Bongkaran Baru Voyage 2608. Alokasikan di Slot 1-4 agar terpisah dan tidak tertumpuk dengan sisa kontainer lama.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            // Plot Bongkaran Lama (Historical/Completed)
            DB::table('container_block_plots')->updateOrInsert(
                [
                    'container_block_id' => $blockF->id,
                    'voyage_number' => 'VOY.2601',
                ],
                [
                    'vessel_name' => 'KM ICON Bravo',
                    'shipment_number' => 'SHP/2026/10/012',
                    'discharge_date' => now()->subDays(10)->toDateString(),
                    'assigned_slots' => 'Slot 5 s/d Slot 8',
                    'target_teus' => 50,
                    'current_teus' => 14,
                    'plot_status' => 'Completed',
                    'notes' => 'Bongkaran Lama Voyage 2601 (Sisa 14 box di Slot 5-8). Jangan ditumpuk kargo baru di atas slot ini sebelum delivery selesai.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $blockH = DB::table('container_block')->where('block_code', 'H')->first();
        if ($blockH) {
            DB::table('container_block_plots')->updateOrInsert(
                [
                    'container_block_id' => $blockH->id,
                    'voyage_number' => 'VOY.90',
                ],
                [
                    'vessel_name' => 'MV Sinar Kudus V.90',
                    'shipment_number' => 'SHP/2026/10/094',
                    'discharge_date' => now()->subDays(2)->toDateString(),
                    'assigned_slots' => 'Slot 1 s/d Slot 4 (All Rows)',
                    'target_teus' => 45,
                    'current_teus' => 20,
                    'plot_status' => 'Active',
                    'notes' => 'Bongkaran Kapal MV Sinar Kudus untuk stuffing barang ekspor di area stuffing.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_block_plots');
        Schema::dropIfExists('container_block');
        Schema::dropIfExists('container_yard');
    }
};
