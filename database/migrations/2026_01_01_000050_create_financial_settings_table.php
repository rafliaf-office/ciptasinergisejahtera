<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('financial_settings')) {
            Schema::create('financial_settings', function (Blueprint $table) {
                $table->id();
                $table->string('setting_key');
                $table->text('setting_value')->nullable();
                $table->string('setting_group')->default('tax');
                $table->string('description')->nullable();
                $table->timestamps();

                $table->unique('setting_key', 'financial_settings_setting_key_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_settings');
    }
};
