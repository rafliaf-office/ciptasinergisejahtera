<?php

use App\Support\MigrationForeignKeyHelper;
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
                $table->integer('vessel_id', true);
                $table->integer('customer_id')->nullable();
                $table->string('vessel_name');
                $table->string('call_sign')->nullable();
                $table->string('imo_number')->nullable();
                $table->string('flag')->default('Indonesia 🇮🇩');
                $table->string('vessel_type')->default('Container Ship (Feeder)');
                $table->string('capacity_teus')->nullable();
                $table->string('grt')->nullable();
                $table->string('dwt')->nullable();
                $table->string('loa')->nullable();
                $table->string('beam')->nullable();
                $table->string('draft')->nullable();
                $table->string('built_year')->nullable();
                $table->string('route_service')->nullable();
                $table->string('shipping_agent')->nullable();
                $table->string('status')->default('Active / Sailing');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'vessel',
            'customer_id',
            'customer',
            'customer_id',
            'vessel_customer_id_foreign',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel');
    }
};
