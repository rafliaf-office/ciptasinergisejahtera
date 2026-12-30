<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Consolidated table replacing legacy container_receiving & container_delivery.
     */
    public function up(): void
    {
        if (!Schema::hasTable('container_lolo')) {
            Schema::create('container_lolo', function (Blueprint $table) {
                $table->integer('lolo_id', true);
                $table->string('lolo_code')->nullable();
                $table->date('tanggal_shift')->nullable();
                $table->time('jam_in_out')->nullable();
                $table->dateTime('tanggal_tagihan')->nullable();
                $table->string('shift')->nullable();
                $table->integer('user_id')->nullable();
                $table->string('staff')->nullable();
                $table->integer('customer_id')->nullable();
                $table->integer('commodity_id')->nullable();
                $table->string('condition')->nullable();
                $table->string('ro_number')->nullable();
                $table->string('do_number')->nullable();
                $table->string('shipper_emkl')->nullable();
                $table->string('nomor_polisi')->nullable();
                $table->string('vessel')->nullable();
                $table->string('pol')->nullable();
                $table->string('pod')->nullable();
                $table->string('tujuan_kepada')->nullable();
                $table->string('tujuan_kota')->nullable();
                $table->string('field')->nullable();
                $table->string('movement_type')->default('Receiving');
                $table->string('note')->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status_activity')->nullable();
                $table->string('harga_lolo')->nullable();
                $table->boolean('is_duplicate')->default(false);
                $table->string('duplicate_tag')->nullable();
                $table->integer('cycle_count')->default(1);
                $table->string('container_lolo_slug')->nullable();
                $table->timestamps();

                $table->index('is_duplicate', 'container_receiving_is_duplicate_index');
                $table->index('commodity_id', 'container_lolo_commodity_id_index');
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_lolo',
            'customer_id',
            'customer',
            'customer_id',
            'FK_container_lolo_127839121',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_lolo');
    }
};
