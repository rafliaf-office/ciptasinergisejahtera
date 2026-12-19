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
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('container_number')->unique();
            $table->string('size'); // 20ft, 40ft, 45ft
            $table->string('block'); // Blok A, B, C, dst.
            $table->integer('slot'); // Posisi horizontal
            $table->integer('row');  // Posisi vertikal
            $table->integer('tier'); // Tingkatan (Stacking)
            $table->enum('status', ['stacking', 'stuffing', 'stripping', 'available']);
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Customer owner
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('containers');
    }
};
