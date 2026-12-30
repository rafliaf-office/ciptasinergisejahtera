<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('container') || !Schema::hasColumn('container', 'container_grade_id')) {
            return;
        }

        if (Schema::hasTable('container_grade') && Schema::hasColumn('container_grade', 'code')) {
            $gradesToInsert = [
                [
                    'code' => 'GRADE_A_PREMIUM',
                    'name' => 'Grade A Premium',
                    'badge_color' => 'emerald',
                    'criteria' => 'Struktur 100% prima & bebas karat, kedap air & cahaya (watertight/light-tight), interior steril tanpa aroma sisa.',
                    'description' => 'Grade kualitas tertinggi. Direkomendasikan untuk kargo bernilai tinggi (high-value), food grade, farmasi, dan elektronik sensitif.',
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'code' => 'GRADE_A_BIASA',
                    'name' => 'Grade A Biasa',
                    'badge_color' => 'blue',
                    'criteria' => 'Struktur kokoh, dinding & lantai sangat baik, minim goresan tanpa kebocoran, pintu dan sistem segel bekerja sempurna.',
                    'description' => 'Standar kualitas utama untuk pengapalan ekspor umum, kargo manufaktur, tekstil, dan general cargo internasional.',
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'code' => 'GRADE_B',
                    'name' => 'Grade B',
                    'badge_color' => 'amber',
                    'criteria' => 'Struktur kuat layak pakai, terdapat karat permukaan ringan atau penyok minor yang tidak mengurangi integritas keamanan kargo.',
                    'description' => 'Kategori kargo umum domestik, muatan industri non-sensitif, komoditas logistik lokal, dan bahan konstruksi.',
                    'is_active' => true,
                    'sort_order' => 3,
                ],
                [
                    'code' => 'GRADE_C',
                    'name' => 'Grade C',
                    'badge_color' => 'rose',
                    'criteria' => 'Kondisi fisik memiliki tanda pemakaian berat, karat sedang, atau perbaikan minor yang masih memenuhi batas toleransi muatan.',
                    'description' => 'Khusus muatan kasar (scrap metal, barang curah kering bertoleransi tinggi, limbah industri) atau kontainer cadangan.',
                    'is_active' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($gradesToInsert as $grd) {
                $exists = DB::table('container_grade')
                    ->where('code', $grd['code'])
                    ->orWhere('name', $grd['name'])
                    ->first();

                if (!$exists) {
                    DB::table('container_grade')->insert([
                        'code' => $grd['code'],
                        'name' => $grd['name'],
                        'badge_color' => $grd['badge_color'],
                        'criteria' => $grd['criteria'],
                        'description' => $grd['description'],
                        'is_active' => $grd['is_active'],
                        'sort_order' => $grd['sort_order'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        DB::statement("ALTER TABLE `container` MODIFY `container_grade_id` INT UNSIGNED NULL;");

        $existingFk = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'container'
              AND CONSTRAINT_NAME = 'fk_container_container_grade'
        ");

        if (empty($existingFk)) {
            DB::statement("
                ALTER TABLE `container`
                ADD CONSTRAINT `fk_container_container_grade`
                FOREIGN KEY (`container_grade_id`)
                REFERENCES `container_grade` (`container_grade_id`)
                ON DELETE SET NULL
                ON UPDATE CASCADE;
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('container')) {
            $existingFk = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'container'
                  AND CONSTRAINT_NAME = 'fk_container_container_grade'
            ");

            if (!empty($existingFk)) {
                DB::statement("ALTER TABLE `container` DROP FOREIGN KEY `fk_container_container_grade`;");
            }
        }
    }
};
