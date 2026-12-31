<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cache_locks')) {
            Schema::create('cache_locks', function (Blueprint $table) {
                $table->string('key');
                $table->string('owner');
                $table->bigInteger('expiration');

                $table->index('expiration', 'cache_locks_expiration_index');
                $table->primary('key');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cache_locks');
    }
};
