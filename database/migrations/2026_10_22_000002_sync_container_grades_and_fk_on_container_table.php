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
        // 1. Pastikan tabel container_grade memiliki data grade standar
        if (Schema::hasTable('container_grade')) {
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

        // 2. Modifikasi kolom container_grade_id di tabel container agar INT UNSIGNED NULL (kompatibel untuk Foreign Key)
        if (Schema::hasTable('container') && Schema::hasColumn('container', 'container_grade_id')) {
            DB::statement("ALTER TABLE `container` MODIFY `container_grade_id` INT UNSIGNED NULL;");

            // Ambil ID grade masing-masing
            $gradePremiumId = DB::table('container_grade')->where('code', 'GRADE_A_PREMIUM')->value('container_grade_id') ?? 1;
            $gradeBiasaId = DB::table('container_grade')->where('code', 'GRADE_A_BIASA')->value('container_grade_id') ?? 2;
            $gradeBId = DB::table('container_grade')->where('code', 'GRADE_B')->value('container_grade_id') ?? 3;
            $gradeCId = DB::table('container_grade')->where('code', 'GRADE_C')->value('container_grade_id') ?? 4;

            // 3. Update data container_grade_id berdasarkan data grade dari container_detail / container_lolo
            $containers = DB::table('container')->get();

            foreach ($containers as $c) {
                // Cari grade dari container_detail terbaru
                $detail = DB::table('container_detail')
                    ->where('container_id', $c->container_id)
                    ->orderBy('container_detail_id', 'desc')
                    ->first();

                $rawGrade = $detail ? $detail->grade : null;

                // Jika belum ada di detail, cari di container_lolo
                if (empty($rawGrade) && Schema::hasTable('container_lolo')) {
                    $lolo = DB::table('container_lolo')
                        ->where('container_number', $c->container_number)
                        ->first();
                    if ($lolo && !empty($lolo->grade)) {
                        $rawGrade = $lolo->grade;
                    }
                }

                $g = strtoupper(trim((string)$rawGrade));

                if (str_contains($g, 'PREMIUM')) {
                    $targetGid = $gradePremiumId;
                } elseif ($g === 'B' || preg_match('/\bGRADE\s*B\b/', $g)) {
                    $targetGid = $gradeBId;
                } elseif ($g === 'C' || preg_match('/\bGRADE\s*C\b/', $g)) {
                    $targetGid = $gradeCId;
                } elseif (str_contains($g, 'B') && !str_contains($g, 'BIASA') && !str_contains($g, 'BGR') && !str_contains($g, 'BLOCK')) {
                    $targetGid = $gradeBId;
                } else {
                    // Cargo Worthy, DRY, GP, HQ/HC, Grade A, A, atau standar operasional umum
                    $targetGid = $gradeBiasaId;
                }

                DB::table('container')
                    ->where('container_id', $c->container_id)
                    ->update(['container_grade_id' => $targetGid]);
            }

            // Fallback untuk container yang container_grade_id masih 0 atau null
            DB::table('container')
                ->where('container_grade_id', 0)
                ->orWhereNull('container_grade_id')
                ->update(['container_grade_id' => $gradeBiasaId]);

            // 4. Tambahkan Foreign Key Constraint ke container_grade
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
