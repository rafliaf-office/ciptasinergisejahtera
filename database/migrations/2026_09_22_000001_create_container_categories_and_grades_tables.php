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
        // 1. Table: container_categories
        if (!Schema::hasTable('container_categories')) {
            Schema::create('container_categories', function (Blueprint $table) {
                $table->increments('category_id');
                $table->string('code', 50)->unique();
                $table->string('name', 100);
                $table->string('type', 50)->default('general'); // general / custom
                $table->text('description')->nullable();
                $table->string('color', 50)->default('blue'); // blue, emerald, indigo, amber, etc
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            // Seed initial categories: Local, Freeuse, Export
            DB::table('container_categories')->insert([
                [
                    'code' => 'LOCAL',
                    'name' => 'Local',
                    'type' => 'general',
                    'description' => 'Kontainer untuk pergerakan logistik, distribusi barang, dan perdagangan domestik/lokal antar wilayah.',
                    'color' => 'blue',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'FREEUSE',
                    'name' => 'Freeuse',
                    'type' => 'general',
                    'description' => 'Kontainer yang dapat digunakan secara fleksibel antar rute/jalur operasional tanpa penalti spesifik.',
                    'color' => 'emerald',
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'EXPORT',
                    'name' => 'Export',
                    'type' => 'general',
                    'description' => 'Kontainer standar internasional khusus muatan dan pergerakan pengiriman barang ekspor ke luar negeri.',
                    'color' => 'indigo',
                    'is_active' => true,
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // 2. Table: container_grades
        if (!Schema::hasTable('container_grades')) {
            Schema::create('container_grades', function (Blueprint $table) {
                $table->increments('grade_id');
                $table->string('code', 50)->unique();
                $table->string('name', 100);
                $table->string('badge_color', 50)->default('emerald'); // emerald, blue, amber, rose
                $table->text('criteria')->nullable(); // Kriteria fisik & kelayakan muatan
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });

            // Seed initial grades: Grade A Premium, Grade A Biasa, Grade B, Grade C
            DB::table('container_grades')->insert([
                [
                    'code' => 'GRADE_A_PREMIUM',
                    'name' => 'Grade A Premium',
                    'badge_color' => 'emerald',
                    'criteria' => 'Struktur 100% prima & bebas karat, kedap air & cahaya (watertight/light-tight), interior steril tanpa aroma sisa.',
                    'description' => 'Grade kualitas tertinggi. Direkomendasikan untuk kargo bernilai tinggi (high-value), food grade, farmasi, dan elektronik sensitif.',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'GRADE_A_BIASA',
                    'name' => 'Grade A Biasa',
                    'badge_color' => 'blue',
                    'criteria' => 'Struktur kokoh, dinding & lantai sangat baik, minim goresan tanpa kebocoran, pintu dan sistem segel bekerja sempurna.',
                    'description' => 'Standar kualitas utama untuk pengapalan ekspor umum, kargo manufaktur, tekstil, dan general cargo internasional.',
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'GRADE_B',
                    'name' => 'Grade B',
                    'badge_color' => 'amber',
                    'criteria' => 'Struktur kuat layak pakai, terdapat karat permukaan ringan atau penyok minor yang tidak mengurangi integritas keamanan kargo.',
                    'description' => 'Kategori kargo umum domestik, muatan industri non-sensitif, komoditas logistik lokal, dan bahan konstruksi.',
                    'is_active' => true,
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'GRADE_C',
                    'name' => 'Grade C',
                    'badge_color' => 'rose',
                    'criteria' => 'Kondisi fisik memiliki tanda pemakaian berat, karat sedang, atau perbaikan minor yang masih memenuhi batas toleransi muatan.',
                    'description' => 'Khusus muatan kasar (scrap metal, barang curah kering bertoleransi tinggi, limbah industri) atau kontainer cadangan.',
                    'is_active' => true,
                    'sort_order' => 4,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // 3. Table: customer_container_categories (Per-Customer Configuration)
        if (!Schema::hasTable('customer_container_categories')) {
            Schema::create('customer_container_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('customer_id');
                $table->unsignedInteger('category_id')->nullable();
                $table->string('custom_code', 50)->nullable();
                $table->string('custom_name', 100)->nullable();
                $table->decimal('rate_lolo_20ft', 15, 2)->nullable()->default(0);
                $table->decimal('rate_lolo_40ft', 15, 2)->nullable()->default(0);
                $table->integer('free_time_days')->nullable()->default(7);
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')->references('customer_id')->on('customer')->onDelete('cascade');
                }
                $table->foreign('category_id')->references('category_id')->on('container_categories')->onDelete('set null');
            });
        }

        // 4. Table: customer_container_grades (Per-Customer Configuration)
        if (!Schema::hasTable('customer_container_grades')) {
            Schema::create('customer_container_grades', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('customer_id');
                $table->unsignedInteger('grade_id')->nullable();
                $table->string('custom_code', 50)->nullable();
                $table->string('custom_name', 100)->nullable();
                $table->text('criteria')->nullable();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')->references('customer_id')->on('customer')->onDelete('cascade');
                }
                $table->foreign('grade_id')->references('grade_id')->on('container_grades')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_container_grades');
        Schema::dropIfExists('customer_container_categories');
        Schema::dropIfExists('container_grades');
        Schema::dropIfExists('container_categories');
    }
};
