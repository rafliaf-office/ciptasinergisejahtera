<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('role_has_permissions')) {
            Schema::create('role_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->unsignedBigInteger('role_id');

                $table->primary(['permission_id', 'role_id']);
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'role_has_permissions',
            'permission_id',
            'permissions',
            'id',
            'role_has_permissions_permission_id_foreign',
            'CASCADE',
            null
        );

        MigrationForeignKeyHelper::addForeignKey(
            'role_has_permissions',
            'role_id',
            'roles',
            'id',
            'role_has_permissions_role_id_foreign',
            'CASCADE',
            null
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('role_has_permissions');
    }
};
