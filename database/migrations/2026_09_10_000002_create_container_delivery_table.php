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
        Schema::create('container_delivery', function (Blueprint $table) {
            $table->id('delivery_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('container_id')->nullable();
            
            // 29 Columns matching Excel specification & Delivery Operations
            $table->string('tanggal')->nullable();
            $table->string('shift')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('container_number')->index();
            $table->string('seal')->nullable();
            $table->string('size')->nullable();
            $table->string('status')->nullable(); // Full / Loaded, Empty, Available, Out
            $table->string('grade')->nullable();
            $table->string('tonase')->nullable();
            $table->string('ro_number')->nullable();
            $table->string('vessel')->nullable();
            $table->string('jam_in_out')->nullable(); // Jam Keluar / Outbound Time
            $table->string('do_number')->nullable();
            $table->string('nomor_polisi')->nullable();
            $table->string('staff')->nullable();
            $table->string('movement_type')->default('Delivery'); // Delivery or Receiving
            $table->string('block')->nullable();
            $table->string('row')->nullable();
            $table->string('tier')->nullable();
            $table->string('group_box')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status_activity')->nullable(); // e.g. GATE OUT / SELESAI
            $table->string('time_stamp')->nullable();
            $table->string('stock_cy')->nullable();
            $table->string('harga_lolo')->nullable();
            $table->string('teus')->nullable();
            $table->string('tanggal_tagihan')->nullable();
            $table->string('bulan_tagihan')->nullable();
            
            // Duplicate tracking & differentiator
            $table->boolean('is_duplicate')->default(false)->index();
            $table->string('duplicate_tag')->nullable(); // e.g. "Gate-Out #2 (2026-09-10)"
            $table->integer('cycle_count')->default(1);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_delivery');
    }
};
