<?php

use App\Support\MigrationForeignKeyHelper;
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
        if (!Schema::hasTable('container') || !Schema::hasColumn('container', 'container_category_id')) {
            return;
        }

        if (Schema::hasTable('container_categories') && Schema::hasColumn('container_categories', 'code')) {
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

        MigrationForeignKeyHelper::addForeignKey(
            'container',
            'container_category_id',
            'container_categories',
            'container_category_id',
            'fk_container_container_category',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        MigrationForeignKeyHelper::dropForeignKeyIfExists('container', 'fk_container_container_category');
    }
};
