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
        // 1. Pastikan tabel container_categories memiliki kategori untuk setiap kepemilikan
        if (Schema::hasTable('container_categories')) {
            $categoriesToInsert = [
                [
                    'code' => 'ICON',
                    'name' => 'ICON',
                    'type' => 'general',
                    'description' => 'Kontainer operasional armada lini pelayaran PT ICONLINE',
                    'color' => 'blue',
                    'is_active' => true,
                    'sort_order' => 4,
                ],
                [
                    'code' => 'PELANGGAN',
                    'name' => 'Pelanggan',
                    'type' => 'general',
                    'description' => 'Kontainer milik pelanggan / shipper-owned container (SOC)',
                    'color' => 'emerald',
                    'is_active' => true,
                    'sort_order' => 5,
                ],
                [
                    'code' => 'BGR',
                    'name' => 'BGR',
                    'type' => 'custom',
                    'description' => 'Kontainer armada mitra logistik BGR',
                    'color' => 'amber',
                    'is_active' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($categoriesToInsert as $cat) {
                $exists = DB::table('container_categories')
                    ->where('code', $cat['code'])
                    ->orWhere('name', $cat['name'])
                    ->first();

                if (!$exists) {
                    DB::table('container_categories')->insert([
                        'code' => $cat['code'],
                        'name' => $cat['name'],
                        'type' => $cat['type'],
                        'description' => $cat['description'],
                        'color' => $cat['color'],
                        'is_active' => $cat['is_active'],
                        'sort_order' => $cat['sort_order'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // 2. Modifikasi kolom container_category_id di tabel container agar INT UNSIGNED NULL (kompatibel untuk Foreign Key)
        if (Schema::hasTable('container') && Schema::hasColumn('container', 'container_category_id')) {
            DB::statement("ALTER TABLE `container` MODIFY `container_category_id` INT UNSIGNED NULL;");

            // Ambil ID kategori masing-masing
            $iconCat = DB::table('container_categories')->where('code', 'ICON')->orWhere('name', 'ICON')->first();
            $pelangganCat = DB::table('container_categories')->where('code', 'PELANGGAN')->orWhere('name', 'Pelanggan')->first();
            $bgrCat = DB::table('container_categories')->where('code', 'BGR')->orWhere('name', 'BGR')->first();

            // 3. Update data container_category_id berdasarkan kolom kepemilikan dan ownership
            if ($iconCat) {
                DB::table('container')
                    ->where(function ($query) {
                        $query->where('kepemilikan', 'ICON')
                              ->orWhere('ownership', 'ICON');
                    })
                    ->update(['container_category_id' => $iconCat->container_category_id]);
            }

            if ($pelangganCat) {
                DB::table('container')
                    ->where(function ($query) {
                        $query->where('kepemilikan', 'Pelanggan')
                              ->orWhere('ownership', 'CUSTOMER');
                    })
                    ->update(['container_category_id' => $pelangganCat->container_category_id]);
            }

            if ($bgrCat) {
                DB::table('container')
                    ->where(function ($query) {
                        $query->where('kepemilikan', 'BGR')
                              ->orWhere('ownership', 'BGR');
                    })
                    ->update(['container_category_id' => $bgrCat->container_category_id]);
            }

            // Fallback untuk container yang container_category_id nya masih 0 atau null
            if ($pelangganCat) {
                DB::table('container')
                    ->where('container_category_id', 0)
                    ->orWhereNull('container_category_id')
                    ->update(['container_category_id' => $pelangganCat->container_category_id]);
            }

            // 4. Tambahkan Foreign Key Constraint ke container_categories
            // Cek apakah foreign key sudah ada sebelumnya
            $existingFk = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'container'
                  AND CONSTRAINT_NAME = 'fk_container_container_category'
            ");

            if (empty($existingFk)) {
                DB::statement("
                    ALTER TABLE `container`
                    ADD CONSTRAINT `fk_container_container_category`
                    FOREIGN KEY (`container_category_id`)
                    REFERENCES `container_categories` (`container_category_id`)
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
                  AND CONSTRAINT_NAME = 'fk_container_container_category'
            ");

            if (!empty($existingFk)) {
                DB::statement("ALTER TABLE `container` DROP FOREIGN KEY `fk_container_container_category`;");
            }
        }
    }
};
