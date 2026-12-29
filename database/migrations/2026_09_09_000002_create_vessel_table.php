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
        if (!Schema::hasTable('vessel')) {
            Schema::create('vessel', function (Blueprint $table) {
                $table->increments('vessel_id');
                
                // Foreign key to customer table
                $table->integer('customer_id')->nullable();
                
                // General & Maritime Identity
                $table->string('vessel_name');
                $table->string('call_sign')->nullable();
                $table->string('imo_number')->nullable();
                $table->string('flag')->default('Indonesia 🇮🇩');
                $table->string('vessel_type')->default('Container Ship (Feeder)');
                
                // Capacity & Tonnage
                $table->string('capacity_teus')->nullable(); // e.g. "1,200 TEUs" or numeric
                $table->string('grt')->nullable();           // Gross Tonnage e.g. "9,850 GT"
                $table->string('dwt')->nullable();           // Deadweight Tonnage e.g. "14,200 DWT"
                
                // Dimensions
                $table->string('loa')->nullable();           // Length Overall e.g. "148.5 m"
                $table->string('beam')->nullable();          // Width/Beam e.g. "23.2 m"
                $table->string('draft')->nullable();         // Max Draft e.g. "8.5 m"
                
                // Operational & Logistics Info
                $table->string('built_year')->nullable();    // e.g. "2018"
                $table->string('route_service')->nullable(); // e.g. "Surabaya - Makassar - Bitung"
                $table->string('shipping_agent')->nullable();// e.g. "PT Meratus Agency"
                $table->string('status')->default('Active / Sailing'); // Active / Sailing, Docked / Berthing, Under Maintenance, Inactive
                $table->text('notes')->nullable();           // Special operational notes
                
                $table->timestamps();

                // Foreign key constraint (if customer table exists)
                if (Schema::hasTable('customer')) {
                    $table->foreign('customer_id')
                          ->references('customer_id')
                          ->on('customer')
                          ->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel');
    }
};
