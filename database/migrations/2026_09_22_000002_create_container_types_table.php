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
        if (!Schema::hasTable('container_types')) {
            Schema::create('container_types', function (Blueprint $table) {
                $table->increments('type_id');
                $table->string('code', 50)->unique(); // 20_GP, 40_HC, 40_GP, 45_HC, 20_RF, 40_HR, 20_OT, 40_FR, 20_TK, 21_GP
                $table->string('name', 100);
                $table->string('size_category', 50)->default('20ft'); // 20ft, 40ft, 45ft, 21ft, custom
                $table->string('iso_type_code', 50)->nullable(); // 22G1, 45G1, 42G1, 22R1, dll
                $table->decimal('teus', 4, 2)->default(1.00); // 1.00, 2.00, 2.25
                $table->string('length_ft', 50)->nullable();
                $table->string('width_ft', 50)->nullable();
                $table->string('height_ft', 50)->nullable();
                $table->string('external_dimensions', 150)->nullable();
                $table->string('internal_dimensions', 150)->nullable();
                $table->string('door_opening', 150)->nullable();
                $table->string('max_gross_weight', 50)->nullable();
                $table->string('tare_weight', 50)->nullable();
                $table->string('max_payload', 50)->nullable();
                $table->string('cubic_capacity_cbm', 50)->nullable();
                $table->text('cargo_suitability')->nullable();
                $table->text('handling_notes')->nullable();
                $table->text('description')->nullable();
                $table->string('badge_color', 50)->default('blue'); // blue, indigo, emerald, amber, purple, rose, cyan
                $table->string('icon', 50)->default('fa-cube');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            // Seed Master Data Size & Jenis Kontainer Standar Industri
            DB::table('container_types')->insert([
                [
                    'code' => '20_GP',
                    'name' => '20ft General Purpose (Standard Dry)',
                    'size_category' => '20ft',
                    'iso_type_code' => '22G1 / 22GP',
                    'teus' => 1.00,
                    'length_ft' => '20 ft (6.06 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '6.058 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => '5.898 m (P) x 2.352 m (L) x 2.393 m (T)',
                    'door_opening' => '2.340 m (Lebar) x 2.280 m (Tinggi)',
                    'max_gross_weight' => '30,480 kg (67,200 lbs)',
                    'tare_weight' => '2,230 kg (4,916 lbs)',
                    'max_payload' => '28,250 kg (62,284 lbs)',
                    'cubic_capacity_cbm' => '33.2 CBM (1,172 cu ft)',
                    'cargo_suitability' => 'General dry cargo, barang dalam box karton, pallet, tekstil, mesin ringan, komoditas kering umum, semen kemasan, biji-bijian, dan suku cadang industri.',
                    'handling_notes' => 'Dilengkapi forklift pocket standar. Daya tumpuk (stacking capacity) hingga 8-9 tier di yard depo dengan perkerasan beton standar ISO.',
                    'description' => 'Kontainer kering standar paling populer dan serbaguna untuk pengangkutan logistik domestik maupun ekspor internasional.',
                    'badge_color' => 'blue',
                    'icon' => 'fa-cube',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '40_HC',
                    'name' => '40ft High Cube Dry Container',
                    'size_category' => '40ft',
                    'iso_type_code' => '45G1 / 40HQ',
                    'teus' => 2.00,
                    'length_ft' => '40 ft (12.19 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '9 ft 6 in (2.89 m)',
                    'external_dimensions' => '12.192 m (P) x 2.438 m (L) x 2.896 m (T)',
                    'internal_dimensions' => '12.032 m (P) x 2.352 m (L) x 2.698 m (T)',
                    'door_opening' => '2.340 m (Lebar) x 2.585 m (Tinggi)',
                    'max_gross_weight' => '32,500 kg (71,650 lbs)',
                    'tare_weight' => '3,900 kg (8,598 lbs)',
                    'max_payload' => '28,600 kg (63,052 lbs)',
                    'cubic_capacity_cbm' => '76.4 CBM (2,698 cu ft)',
                    'cargo_suitability' => 'Kargo bervolume besar tapi berbobot ringan/sedang (voluminous cargo), furniture, pakaian gantung (GOH), elektronik konsumen, mainan, kemasan plastik, dan produk manufaktur berukuran tinggi.',
                    'handling_notes' => 'Memiliki ketinggian ekstra 1 kaki (30 cm) dibanding GP biasa. Wajib perhatikan clearance jembatan saat trucking & alokasi blok High-Cube di yard.',
                    'description' => 'Kontainer berkapasitas ekstra kubikasi dengan tinggi 9.5 ft, memaksimalkan volume muatan per TEU.',
                    'badge_color' => 'indigo',
                    'icon' => 'fa-boxes-stacked',
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '40_GP',
                    'name' => '40ft General Purpose (Standard Dry)',
                    'size_category' => '40ft',
                    'iso_type_code' => '42G1 / 40GP',
                    'teus' => 2.00,
                    'length_ft' => '40 ft (12.19 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '12.192 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => '12.032 m (P) x 2.352 m (L) x 2.393 m (T)',
                    'door_opening' => '2.340 m (Lebar) x 2.280 m (Tinggi)',
                    'max_gross_weight' => '30,480 kg (67,200 lbs)',
                    'tare_weight' => '3,780 kg (8,333 lbs)',
                    'max_payload' => '26,700 kg (58,867 lbs)',
                    'cubic_capacity_cbm' => '67.7 CBM (2,391 cu ft)',
                    'cargo_suitability' => 'Kargo kering berbobot standar dengan panjang lebih dari 6 meter, pipa, batang besi, perlengkapan interior, produk kertas, dan general manufactured goods.',
                    'handling_notes' => 'Penanganan dengan spreader top-lift 40ft (Reach Stacker / RTG Crane). Stacking aman hingga 7-8 tier di yard.',
                    'description' => 'Kontainer kering standar panjang 40 kaki untuk pengiriman barang berukuran panjang dan volume besar.',
                    'badge_color' => 'sky',
                    'icon' => 'fa-box',
                    'is_active' => true,
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '45_HC',
                    'name' => '45ft High Cube Pallet Wide',
                    'size_category' => '45ft',
                    'iso_type_code' => 'L5G1 / 45HQ',
                    'teus' => 2.25,
                    'length_ft' => '45 ft (13.71 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '9 ft 6 in (2.89 m)',
                    'external_dimensions' => '13.716 m (P) x 2.438 m (L) x 2.896 m (T)',
                    'internal_dimensions' => '13.556 m (P) x 2.352 m (L) x 2.698 m (T)',
                    'door_opening' => '2.340 m (Lebar) x 2.585 m (Tinggi)',
                    'max_gross_weight' => '32,500 kg (71,650 lbs)',
                    'tare_weight' => '4,800 kg (10,582 lbs)',
                    'max_payload' => '27,700 kg (61,068 lbs)',
                    'cubic_capacity_cbm' => '86.0 CBM (3,037 cu ft)',
                    'cargo_suitability' => 'Kargo retail super volume, pengiriman lintas benua / intermodal khusus, distribusi produk e-commerce berskala masif.',
                    'handling_notes' => 'Membutuhkan chassis trailer khusus 45ft dan jalur yard dengan radius belokan yang lebih lebar.',
                    'description' => 'Kontainer ekstra panjang dan tinggi untuk efisiensi maksimal kapasitas kargo berukuran sangat besar.',
                    'badge_color' => 'purple',
                    'icon' => 'fa-truck-ramp-box',
                    'is_active' => true,
                    'sort_order' => 4,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '20_RF',
                    'name' => '20ft Reefer (Refrigerated Container)',
                    'size_category' => '20ft',
                    'iso_type_code' => '22R1 / 20RF',
                    'teus' => 1.00,
                    'length_ft' => '20 ft (6.06 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '6.058 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => '5.444 m (P) x 2.268 m (L) x 2.276 m (T)',
                    'door_opening' => '2.268 m (Lebar) x 2.210 m (Tinggi)',
                    'max_gross_weight' => '30,480 kg (67,200 lbs)',
                    'tare_weight' => '2,990 kg (6,592 lbs)',
                    'max_payload' => '27,490 kg (60,608 lbs)',
                    'cubic_capacity_cbm' => '28.3 CBM (999 cu ft)',
                    'cargo_suitability' => 'Makanan beku (frozen seafood, daging sapi/ayam), es krim, buah-buahan segar, sayuran, produk susu (dairy), vaksin, dan obat-obatan farmasi sensitif suhu (-30°C s/d +30°C).',
                    'handling_notes' => 'Wajib terhubung ke reefer plug power point di yard. Monitoring temperatur berkala (PTIT test) & inspeksi genset.',
                    'description' => 'Kontainer berpendingin terisolasi termal dengan mesin pendingin aktif untuk kargo yang memerlukan kontrol temperatur ketat.',
                    'badge_color' => 'cyan',
                    'icon' => 'fa-snowflake',
                    'is_active' => true,
                    'sort_order' => 5,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '40_HR',
                    'name' => '40ft High Cube Reefer',
                    'size_category' => '40ft',
                    'iso_type_code' => '45R1 / 40RH',
                    'teus' => 2.00,
                    'length_ft' => '40 ft (12.19 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '9 ft 6 in (2.89 m)',
                    'external_dimensions' => '12.192 m (P) x 2.438 m (L) x 2.896 m (T)',
                    'internal_dimensions' => '11.583 m (P) x 2.290 m (L) x 2.544 m (T)',
                    'door_opening' => '2.290 m (Lebar) x 2.535 m (Tinggi)',
                    'max_gross_weight' => '34,000 kg (74,957 lbs)',
                    'tare_weight' => '4,480 kg (9,876 lbs)',
                    'max_payload' => '29,520 kg (65,081 lbs)',
                    'cubic_capacity_cbm' => '67.5 CBM (2,384 cu ft)',
                    'cargo_suitability' => 'Ekspor ikan tuna, udang beku, daging beku kapasitas besar, buah impor (apel, jeruk, anggur), cokelat, dan produk bioteknologi.',
                    'handling_notes' => 'Memerlukan reefer yard gantry power connection 380V/440V 3-phase. Cek dehumidification & airflow lantai T-floor.',
                    'description' => 'Kontainer pendingin ukuran 40 kaki dengan ketinggian high-cube untuk kapasitas tonase dan kubikasi kargo dingin maksimal.',
                    'badge_color' => 'teal',
                    'icon' => 'fa-temperature-arrow-down',
                    'is_active' => true,
                    'sort_order' => 6,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '20_OT',
                    'name' => '20ft Open Top Container',
                    'size_category' => '20ft',
                    'iso_type_code' => '22U1 / 20OT',
                    'teus' => 1.00,
                    'length_ft' => '20 ft (6.06 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '6.058 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => '5.898 m (P) x 2.352 m (L) x 2.348 m (T)',
                    'door_opening' => '2.340 m (Lebar) x 2.280 m (Tinggi)',
                    'max_gross_weight' => '30,480 kg (67,200 lbs)',
                    'tare_weight' => '2,350 kg (5,180 lbs)',
                    'max_payload' => '28,130 kg (62,020 lbs)',
                    'cubic_capacity_cbm' => '32.5 CBM (1,148 cu ft)',
                    'cargo_suitability' => 'Barang berukuran tinggi yang harus dimuat menggunakan overhead crane dari atas (over-height cargo), marmer, balok kayu, mesin industri, plat baja, dan kaca lembaran besar.',
                    'handling_notes' => 'Dilengkapi atap terpal lepas-pasang (tarpaulin TIR-approved) dan balok atap (roof bows). Periksa segel tali terpal.',
                    'description' => 'Kontainer terbuka di bagian atas dengan penutup terpal yang dapat dilepas untuk pemuatan kargo tinggi dari atas.',
                    'badge_color' => 'amber',
                    'icon' => 'fa-box-open',
                    'is_active' => true,
                    'sort_order' => 7,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '40_FR',
                    'name' => '40ft Flat Rack Container',
                    'size_category' => '40ft',
                    'iso_type_code' => '42P3 / 40FR',
                    'teus' => 2.00,
                    'length_ft' => '40 ft (12.19 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '12.192 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => '12.032 m (P) x 2.230 m (L) x 1.955 m (T)',
                    'door_opening' => 'Tanpa dinding samping / Open Sided',
                    'max_gross_weight' => '45,000 kg (99,208 lbs)',
                    'tare_weight' => '5,000 kg (11,023 lbs)',
                    'max_payload' => '40,000 kg (88,185 lbs)',
                    'cubic_capacity_cbm' => '52.7 CBM (Out of Gauge / OOG)',
                    'cargo_suitability' => 'Kargo berdimensi lebih (Out of Gauge / OOG), alat berat proyek (excavator, bulldozer), boiler pabrik, turbin listrik, yacht, transformator besar, dan pipa raksasa.',
                    'handling_notes' => 'Dilengkapi tiang sudut lipat (collapsible end frames). Pengikatan lashing kawat baja (wire rope lashing) wajib tersertifikasi.',
                    'description' => 'Kontainer tanpa dinding samping dan atap untuk mengangkut muatan berat dan kargo ekstra lebar/tinggi.',
                    'badge_color' => 'rose',
                    'icon' => 'fa-trailer',
                    'is_active' => true,
                    'sort_order' => 8,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '20_TK',
                    'name' => '20ft ISO Tank Container',
                    'size_category' => '20ft',
                    'iso_type_code' => '22T6 / 20TK',
                    'teus' => 1.00,
                    'length_ft' => '20 ft (6.06 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '6.058 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => 'Tangki Silinder Baja Stainless Steel 316',
                    'door_opening' => 'Manhole Atas (Ø 500 mm) & Katup Bawah (Bottom Discharge)',
                    'max_gross_weight' => '36,000 kg (79,366 lbs)',
                    'tare_weight' => '3,650 kg (8,047 lbs)',
                    'max_payload' => '32,350 kg (71,319 lbs)',
                    'cubic_capacity_cbm' => '26,000 Liter (26.0 CBM)',
                    'cargo_suitability' => 'Cairan industri, minyak kelapa sawit (CPO), bahan bakar, alkohol, sirup food grade, bahan kimia cair berbahaya (IMO Type 1 & 2) maupun non-hazardous.',
                    'handling_notes' => 'Dilengkapi sertifikasi uji tekanan hidrostatik & sertifikat IMO/CSC. Inspeksi grounding anti-statis saat handling.',
                    'description' => 'Tangki bejana tekan silinder berbingkai struktur ISO 20 kaki untuk transportasi cairan curah dan gas cair aman.',
                    'badge_color' => 'emerald',
                    'icon' => 'fa-oil-well',
                    'is_active' => true,
                    'sort_order' => 9,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => '21_GP',
                    'name' => '21ft Domestic Special Purpose',
                    'size_category' => '21ft',
                    'iso_type_code' => 'CUSTOM-21',
                    'teus' => 1.05,
                    'length_ft' => '21 ft (6.40 m)',
                    'width_ft' => '8 ft (2.44 m)',
                    'height_ft' => '8 ft 6 in (2.59 m)',
                    'external_dimensions' => '6.400 m (P) x 2.438 m (L) x 2.591 m (T)',
                    'internal_dimensions' => '6.240 m (P) x 2.352 m (L) x 2.393 m (T)',
                    'door_opening' => '2.340 m (Lebar) x 2.280 m (Tinggi)',
                    'max_gross_weight' => '30,480 kg (67,200 lbs)',
                    'tare_weight' => '2,400 kg (5,291 lbs)',
                    'max_payload' => '28,080 kg (61,909 lbs)',
                    'cubic_capacity_cbm' => '35.1 CBM (1,240 cu ft)',
                    'cargo_suitability' => 'Distribusi logistik antarpulau domestik (antar pulau Indonesia), muatan perkebunan, dan angkutan truk khusus 21ft.',
                    'handling_notes' => 'Alokasi penempatan di blok khusus atau slot adaptable yang mengakomodasi panjang ekstra 1 kaki.',
                    'description' => 'Ukuran modifikasi khusus jalur distribusi logistik regional domestik dengan panjang 21 kaki.',
                    'badge_color' => 'orange',
                    'icon' => 'fa-arrows-left-right',
                    'is_active' => true,
                    'sort_order' => 10,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_types');
    }
};
