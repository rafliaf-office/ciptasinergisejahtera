<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_size')) {
            return;
        }

        if (!Schema::hasColumn('container_size', 'tare_weight_ton')) {
            Schema::table('container_size', function (Blueprint $table) {
                $table->decimal('tare_weight_ton', 6, 2)->nullable()->after('tare_weight');
            });
        }

        // Data tare weight tertinggi berdasarkan standar global ISO, diurutkan dari terkecil ke terbesar
        $tareWeights = [
            '20_GP' => ['tare_weight' => '2,400 kg (5,291 lbs)',  'tare_weight_ton' => 2.40, 'sort_order' => 1],
            '20_OT' => ['tare_weight' => '2,450 kg (5,401 lbs)',  'tare_weight_ton' => 2.45, 'sort_order' => 2],
            '21_GP' => ['tare_weight' => '2,500 kg (5,512 lbs)',  'tare_weight_ton' => 2.50, 'sort_order' => 3],
            '20_RF' => ['tare_weight' => '3,200 kg (7,055 lbs)',  'tare_weight_ton' => 3.20, 'sort_order' => 4],
            '40_GP' => ['tare_weight' => '4,000 kg (8,818 lbs)',  'tare_weight_ton' => 4.00, 'sort_order' => 5],
            '20_TK' => ['tare_weight' => '4,200 kg (9,259 lbs)',  'tare_weight_ton' => 4.20, 'sort_order' => 6],
            '40_HC' => ['tare_weight' => '4,200 kg (9,259 lbs)',  'tare_weight_ton' => 4.20, 'sort_order' => 7],
            '40_HR' => ['tare_weight' => '4,800 kg (10,582 lbs)', 'tare_weight_ton' => 4.80, 'sort_order' => 8],
            '45_HC' => ['tare_weight' => '5,000 kg (11,023 lbs)', 'tare_weight_ton' => 5.00, 'sort_order' => 9],
            '40_FR' => ['tare_weight' => '5,500 kg (12,125 lbs)', 'tare_weight_ton' => 5.50, 'sort_order' => 10],
        ];

        foreach ($tareWeights as $code => $data) {
            DB::table('container_size')
                ->where('code', $code)
                ->update([
                    'tare_weight' => $data['tare_weight'],
                    'tare_weight_ton' => $data['tare_weight_ton'],
                    'sort_order' => $data['sort_order'],
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('container_size') && Schema::hasColumn('container_size', 'tare_weight_ton')) {
            Schema::table('container_size', function (Blueprint $table) {
                $table->dropColumn('tare_weight_ton');
            });
        }
    }
};
