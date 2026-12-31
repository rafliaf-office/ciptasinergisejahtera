<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('model_has_permissions')) {
            Schema::create('model_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');

                $table->index(['model_id', 'model_type'], 'model_has_permissions_model_id_model_type_index');
                $table->primary(['permission_id', 'model_id', 'model_type']);
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'model_has_permissions',
            'permission_id',
            'permissions',
            'id',
            'model_has_permissions_permission_id_foreign',
            'CASCADE',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('model_has_permissions');
    }
};
