<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Obsolete: ownership and kepemilikan were normalized into container_ownership and container_detail.
     */
    public function up(): void
    {
        // Normalized into container_ownership & container_detail.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op.
    }
};
