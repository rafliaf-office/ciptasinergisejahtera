<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Migrasi data posisi aktif dari container_detail ke container_block_detail
        if (
            Schema::hasTable('container_detail')
            && Schema::hasTable('container_block_detail')
            && Schema::hasTable('container_block')
            && Schema::hasColumn('container_detail', 'block')
        ) {
            $blocksByCode = DB::table('container_block')
                ->pluck('container_block_id', 'block_code')
                ->mapWithKeys(fn($id, $code) => [strtoupper(trim((string)$code)) => (int)$id])
                ->all();

            $rows = DB::table('container_detail as cd')
                ->join('container as c', 'cd.container_id', '=', 'c.container_id')
                ->where('c.cy', 'active')
                ->whereNotNull('cd.block')
                ->where('cd.block', '!=', '')
                ->where('cd.block', '!=', '-')
                ->select('cd.container_id', 'cd.block', 'cd.slot', 'cd.row', 'cd.tier')
                ->get();

            foreach ($rows as $r) {
                $rawBlock = strtoupper(trim((string)$r->block));
                $clean = trim(preg_replace('/\bBLOK\b/i', '', $rawBlock));
                $blockCode = '';
                if (preg_match('/^([A-Z])/', $clean, $m)) {
                    $blockCode = $m[1];
                }

                if ($blockCode === '' || !isset($blocksByCode[$blockCode])) {
                    continue;
                }

                $blockId = $blocksByCode[$blockCode];

                $slot = 0;
                if (!empty($r->slot) && $r->slot !== '-') {
                    $slot = (int)preg_replace('/[^0-9]/', '', (string)$r->slot);
                }
                if ($slot <= 0) {
                    if (preg_match('/(\d+)\s*$/', $rawBlock, $sm)) {
                        $slot = (int)$sm[1];
                    } else {
                        $slot = 1;
                    }
                }

                $row = !empty($r->row) && $r->row !== '-'
                    ? (int)preg_replace('/[^0-9]/', '', (string)$r->row)
                    : 1;
                $tier = !empty($r->tier) && $r->tier !== '-'
                    ? (int)preg_replace('/[^0-9]/', '', (string)$r->tier)
                    : 1;

                DB::table('container_block_detail')->updateOrInsert(
                    ['container_id' => (int)$r->container_id],
                    [
                        'container_block_id' => $blockId,
                        'slot' => max(1, $slot),
                        'row' => max(1, $row),
                        'tier' => max(1, $tier),
                    ]
                );
            }
        }

        // 2. Hapus kolom block, row, slot, tier dari container_detail
        if (Schema::hasTable('container_detail')) {
            $dropCols = [];
            foreach (['block', 'row', 'slot', 'tier'] as $col) {
                if (Schema::hasColumn('container_detail', $col)) {
                    $dropCols[] = $col;
                }
            }
            if (!empty($dropCols)) {
                Schema::table('container_detail', function (Blueprint $table) use ($dropCols) {
                    $table->dropColumn($dropCols);
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('container_detail')) {
            Schema::table('container_detail', function (Blueprint $table) {
                if (!Schema::hasColumn('container_detail', 'block')) {
                    $table->string('block', 50)->nullable()->after('yard');
                }
                if (!Schema::hasColumn('container_detail', 'row')) {
                    $table->string('row', 20)->nullable()->after('block');
                }
                if (!Schema::hasColumn('container_detail', 'slot')) {
                    $table->string('slot', 20)->nullable()->after('row');
                }
                if (!Schema::hasColumn('container_detail', 'tier')) {
                    $table->string('tier', 20)->nullable()->after('slot');
                }
            });
        }
    }
};
