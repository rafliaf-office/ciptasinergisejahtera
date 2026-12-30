<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
                $table->integer('container_yard_id', true);
                $table->string('yard_code', 30)->unique('container_yard_yard_code_unique');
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
                $table->integer('container_block_id', true);
                $table->integer('container_yard_id');
                $table->string('block_code', 10)->unique('container_block_block_code_unique');
                $table->string('name', 50);
                $table->string('category_type', 30)->default('EMPTY');
                $table->integer('slots')->default(4);
                $table->integer('rows')->default(6);
                $table->integer('ground_capacity')->default(24);
                $table->integer('max_tier')->default(4);
                $table->integer('total_capacity')->default(96);
                $table->string('color_theme', 30)->default('amber');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block',
            'container_yard_id',
            'container_yard',
            'container_yard_id',
            'FK_container_block',
            'CASCADE',
            'CASCADE'
        );

        // 3. Create container_block_detail table
        if (!Schema::hasTable('container_block_detail')) {
            Schema::create('container_block_detail', function (Blueprint $table) {
                $table->integer('container_block_detail_id', true);
                $table->integer('container_block_id');
                $table->integer('container_id');
                $table->string('slot');
                $table->string('row');
                $table->string('tier');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_detail',
            'container_block_id',
            'container_block',
            'container_block_id',
            'FK_container_block_detail',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_detail',
            'container_id',
            'container',
            'container_id',
            'FK_container_block_detail_9898',
            'CASCADE',
            'CASCADE'
        );

        // 4. Create container_block_plots table
        if (!Schema::hasTable('container_block_plots')) {
            Schema::create('container_block_plots', function (Blueprint $table) {
                $table->integer('container_block_plot_id', true);
                $table->integer('container_block_id');
                $table->integer('vessel_id');
                $table->string('vessel_name', 150);
                $table->string('voyage_number', 50)->default('-');
                $table->string('shipment_number', 100)->nullable();
                $table->date('discharge_date')->nullable();
                $table->string('assigned_slots', 100)->default('Semua Slot / Row');
                $table->integer('target_teus')->default(40);
                $table->integer('current_teus')->default(0);
                $table->string('plot_status', 30)->default('Active');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_plots',
            'vessel_id',
            'vessel',
            'vessel_id',
            'FK_container_block_plots',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_block_plots',
            'container_block_id',
            'container_block',
            'container_block_id',
            'FK_container_block_plots_11223311',
            'CASCADE',
            'CASCADE'
        );

        // 5. Seed container_yard (Depo A & Depo B)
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
                'description' => 'Area Depo B sisi timur untuk Full Container (Blok F, G, H) dan Empty Container (Blok I, J) dekat area stuffing, gudang & gate.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $depoB = DB::table('container_yard')->where('yard_code', 'DEPO_B')->first();

        if (!$depoA || !$depoB) {
            return;
        }

        $depoAId = $depoA->container_yard_id ?? $depoA->id ?? null;
        $depoBId = $depoB->container_yard_id ?? $depoB->id ?? null;

        if (!$depoAId || !$depoBId) {
            return;
        }

        $blocks = [
            [
                'container_yard_id' => $depoAId,
                'block_code' => 'A',
                'name' => 'Blok A',
                'category_type' => 'EMPTY',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 96,
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok A Stacking Empty Container (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoAId,
                'block_code' => 'B',
                'name' => 'Blok B',
                'category_type' => 'EMPTY',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 96,
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok B Stacking Empty Container (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoAId,
                'block_code' => 'C',
                'name' => 'Blok C',
                'category_type' => 'EMPTY',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 96,
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok C Stacking Empty Container (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoAId,
                'block_code' => 'D',
                'name' => 'Blok D',
                'category_type' => 'EMPTY',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 96,
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok D Stacking Empty Container (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoAId,
                'block_code' => 'E',
                'name' => 'Blok E',
                'category_type' => 'EMPTY',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 96,
                'color_theme' => 'amber',
                'description' => 'Depo A - Blok E Stacking Empty Container (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoBId,
                'block_code' => 'F',
                'name' => 'Blok F',
                'category_type' => 'FULL',
                'slots' => 8,
                'rows' => 4,
                'ground_capacity' => 32,
                'max_tier' => 4,
                'total_capacity' => 128,
                'color_theme' => 'blue',
                'description' => 'Depo B - Blok F Stacking Full Container (8 Slot × 4 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoBId,
                'block_code' => 'G',
                'name' => 'Blok G',
                'category_type' => 'FULL',
                'slots' => 8,
                'rows' => 4,
                'ground_capacity' => 32,
                'max_tier' => 4,
                'total_capacity' => 128,
                'color_theme' => 'blue',
                'description' => 'Depo B - Blok G Stacking Full Container (8 Slot × 4 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoBId,
                'block_code' => 'H',
                'name' => 'Blok H',
                'category_type' => 'FULL',
                'slots' => 4,
                'rows' => 6,
                'ground_capacity' => 24,
                'max_tier' => 4,
                'total_capacity' => 96,
                'color_theme' => 'blue',
                'description' => 'Depo B - Blok H Stacking Full Container dekat area stuffing & gudang (4 Slot × 6 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoBId,
                'block_code' => 'I',
                'name' => 'Blok I',
                'category_type' => 'EMPTY',
                'slots' => 3,
                'rows' => 4,
                'ground_capacity' => 12,
                'max_tier' => 4,
                'total_capacity' => 48,
                'color_theme' => 'amber',
                'description' => 'Depo B - Blok I Stacking Empty Container dekat washing repair (3 Slot × 4 Row, 4 Tier)',
            ],
            [
                'container_yard_id' => $depoBId,
                'block_code' => 'J',
                'name' => 'Blok J',
                'category_type' => 'EMPTY',
                'slots' => 10,
                'rows' => 4,
                'ground_capacity' => 40,
                'max_tier' => 4,
                'total_capacity' => 160,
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_block_plots');
        Schema::dropIfExists('container_block_detail');
        Schema::dropIfExists('container_block');
        Schema::dropIfExists('container_yard');
    }
};
