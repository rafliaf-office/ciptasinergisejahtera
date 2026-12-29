<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mengganti tabel yard_blocks menjadi container_block yang terhubung FK ke container_yard.
     */
    public function up(): void
    {
        Schema::dropIfExists('yard_blocks');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Replaced by container_block
    }
};
