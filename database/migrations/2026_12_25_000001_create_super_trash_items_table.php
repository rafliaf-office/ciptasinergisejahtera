<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('super_trash_items')) {
            return;
        }

        Schema::create('super_trash_items', function (Blueprint $table) {
            $table->bigIncrements('trash_id');
            $table->string('module_key', 40)->index();
            $table->string('module_label', 80);
            $table->string('table_name', 80);
            $table->string('primary_key', 80);
            $table->string('record_id', 80);
            $table->string('record_label', 255);
            $table->text('summary')->nullable();
            $table->longText('payload_json');
            $table->longText('related_records_json')->nullable();
            $table->longText('files_json')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->string('deleted_by_name', 120)->nullable();
            $table->timestamp('deleted_at')->index();
            $table->timestamp('expires_at')->index();
            $table->timestamps();

            $table->index(['module_key', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('super_trash_items');
    }
};
