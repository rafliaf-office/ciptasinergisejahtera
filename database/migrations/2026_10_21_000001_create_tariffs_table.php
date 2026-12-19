<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('tariffs')) {
            Schema::create('tariffs', function (Blueprint $table) {
                $table->id();
                $table->string('tariff_code')->unique(); // e.g. 'LOLO-20F', 'STRG-20F', 'WASH-WATER', 'REPAIR-LABOR'
                $table->string('service_name'); // e.g. 'LoLo 20ft Full', 'Cuci Water Wash', etc.
                $table->string('category')->index(); // 'lolo', 'storage_container', 'storage_gudang', 'washing', 'repair', 'other'
                $table->string('size_type')->nullable(); // '20ft', '40ft', '45ft', 'Reefer', 'CBM', 'Ton', 'm²', 'All'
                $table->string('unit')->default('Unit'); // 'Box/Lift', 'Box/Hari', 'm²/Bulan', 'Ton/Hari', 'Box/Cuci', 'Jam Kerja', 'Unit', 'm³'
                $table->decimal('rate', 15, 2)->default(0); // Tarif IDR
                $table->integer('free_days')->default(0); // Masa Bebas (hari)
                $table->string('currency')->default('IDR');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('customer_id')->nullable(); // Nullable for general default, or customer specific
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tariffs');
    }
};
