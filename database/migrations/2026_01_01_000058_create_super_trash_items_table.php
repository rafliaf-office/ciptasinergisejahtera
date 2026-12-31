<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('super_trash_items')) {
            Schema::create('super_trash_items', function (Blueprint $table) {
                $table->bigIncrements('trash_id');
                $table->string('module_key', 40);
                $table->string('module_label', 80);
                $table->string('table_name', 80);
                $table->string('primary_key', 80);
                $table->string('record_id', 80);
                $table->string('record_label');
                $table->text('summary')->nullable();
                $table->longText('payload_json');
                $table->longText('related_records_json')->nullable();
                $table->longText('files_json')->nullable();
                $table->unsignedBigInteger('deleted_by')->nullable();
                $table->string('deleted_by_name', 120)->nullable();
                $table->timestamp('deleted_at');
                $table->timestamp('expires_at');
                $table->timestamps();

                $table->index('deleted_at', 'super_trash_items_deleted_at_index');
                $table->index('expires_at', 'super_trash_items_expires_at_index');
                $table->index(['module_key', 'deleted_at'], 'super_trash_items_module_key_deleted_at_index');
                $table->index('module_key', 'super_trash_items_module_key_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('super_trash_items');
    }
};
