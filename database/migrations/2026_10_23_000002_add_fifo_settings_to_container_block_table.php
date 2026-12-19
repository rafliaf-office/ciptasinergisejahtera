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
        if (Schema::hasTable('container_block')) {
            Schema::table('container_block', function (Blueprint $table) {
                if (!Schema::hasColumn('container_block', 'is_fifo_active')) {
                    $table->boolean('is_fifo_active')->default(true)->after('is_active');
                }
                if (!Schema::hasColumn('container_block', 'fifo_rule_mode')) {
                    $table->string('fifo_rule_mode', 50)->default('DISCHARGE_DATE')->after('is_fifo_active'); // DISCHARGE_DATE, RECEIVING_DATE, MANUAL_PRIORITY
                }
                if (!Schema::hasColumn('container_block', 'fifo_priority_level')) {
                    $table->integer('fifo_priority_level')->default(1)->after('fifo_rule_mode'); // 1 = Prioritas Utama, 2 = Menengah, dst
                }
                if (!Schema::hasColumn('container_block', 'fifo_strictness')) {
                    $table->string('fifo_strictness', 30)->default('STRICT')->after('fifo_priority_level'); // STRICT, WARNING
                }
                if (!Schema::hasColumn('container_block', 'fifo_buffer_tolerance')) {
                    $table->integer('fifo_buffer_tolerance')->default(0)->after('fifo_strictness'); // Sisa toleransi box
                }
                if (!Schema::hasColumn('container_block', 'fifo_notes')) {
                    $table->text('fifo_notes')->nullable()->after('fifo_buffer_tolerance');
                }
            });

            // Set default FIFO settings:
            // Blok A s/d E & I, J (EMPTY): FIFO Aktif, STRICT
            // Blok F s/d H (FULL): FIFO Non-aktif (karena FCL)
            DB::table('container_block')
                ->whereIn('block_code', ['A', 'B', 'C', 'D', 'E', 'I', 'J'])
                ->update([
                    'is_fifo_active' => true,
                    'fifo_rule_mode' => 'DISCHARGE_DATE',
                    'fifo_priority_level' => 1,
                    'fifo_strictness' => 'STRICT',
                    'fifo_buffer_tolerance' => 0,
                    'fifo_notes' => 'Aturan FIFO aktif. Kontainer empty dari bongkaran kapal lama wajib dihabiskan sebelum pengeluaran dari blok kapal baru.',
                ]);

            DB::table('container_block')
                ->whereIn('block_code', ['F', 'G', 'H'])
                ->update([
                    'is_fifo_active' => false,
                    'fifo_rule_mode' => 'DISCHARGE_DATE',
                    'fifo_priority_level' => 3,
                    'fifo_strictness' => 'WARNING',
                    'fifo_buffer_tolerance' => 0,
                    'fifo_notes' => 'Blok Full Container (FCL). Pengeluaran mengikuti B/L spesifik pengirim/penerima tanpa batasan kuota antrean FIFO empty.',
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('container_block')) {
            Schema::table('container_block', function (Blueprint $table) {
                $columns = ['is_fifo_active', 'fifo_rule_mode', 'fifo_priority_level', 'fifo_strictness', 'fifo_buffer_tolerance', 'fifo_notes'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('container_block', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
