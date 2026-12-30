<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Obsolete: container_delivery was merged into container_lolo.
     */
    public function up(): void
    {
        // Merged into container_lolo (created by 2026_09_10_000001_create_container_receiving_table.php).
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_delivery');
    }
};
