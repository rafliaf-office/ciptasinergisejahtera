<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('container_size')) {
            return;
        }

        $now = now();

        DB::table('container_size')->updateOrInsert(
            ['code' => '41_HIGH_CUBE'],
            [
                'name' => '41ft High Cube Domestic Dry Container',
                'size_category' => '41ft',
                'iso_type_code' => 'CUSTOM-41HC',
                'teus' => 2.05,
                'length_ft' => '41 ft (12.50 m)',
                'width_ft' => '8 ft (2.44 m)',
                'height_ft' => '9 ft 6 in (2.89 m)',
                'external_dimensions' => '12.497 m (P) x 2.438 m (L) x 2.896 m (T)',
                'internal_dimensions' => '12.337 m (P) x 2.352 m (L) x 2.698 m (T)',
                'door_opening' => '2.340 m (Lebar) x 2.585 m (Tinggi)',
                'max_gross_weight' => '32,500 kg (71,650 lbs)',
                'tare_weight' => '4,300 kg (9,480 lbs)',
                'tare_weight_ton' => 4.30,
                'max_payload' => '28,200 kg (62,170 lbs)',
                'cubic_capacity_cbm' => '78.3 CBM (2,765 cu ft)',
                'cargo_suitability' => 'Kargo domestik bervolume ekstra besar dan tinggi, distribusi antarpulau Indonesia, barang dalam karton/pallet, furniture, kemasan plastik, garmen, dan muatan ringan-sedang berdimensi panjang.',
                'handling_notes' => 'Ukuran non-ISO (modifikasi domestik panjang 41 kaki / tinggi 9.5 ft). Perhatikan alokasi slot blok khusus High-Cube di yard, radius belokan trailer, serta clearance ketinggian jembatan saat trucking.',
                'description' => 'Kontainer kering domestik khusus berukuran panjang 41 kaki dengan tinggi High Cube (9.5 ft) untuk kapasitas kubikasi muatan lebih besar dibanding 40ft HC standar.',
                'badge_color' => 'indigo',
                'icon' => 'fa-boxes-stacked',
                'is_active' => 1,
                'sort_order' => 12,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        if (!Schema::hasTable('container_size')) {
            return;
        }

        DB::table('container_size')->where('code', '41_HIGH_CUBE')->delete();
    }
};
