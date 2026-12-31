<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('activity_notifications')) {
            Schema::create('activity_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('actor_id')->nullable();
                $table->string('actor_name', 120);
                $table->string('actor_email', 150)->nullable();
                $table->string('actor_role', 60)->nullable();
                $table->string('action', 24);
                $table->string('module', 80);
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('subject_type', 120)->nullable();
                $table->string('subject_id', 64)->nullable();
                $table->string('subject_label', 180)->nullable();
                $table->string('http_method', 10)->nullable();
                $table->string('route_name', 140)->nullable();
                $table->string('url', 500)->nullable();
                $table->string('target_url', 500)->nullable();
                $table->json('changes')->nullable();
                $table->unsignedInteger('affected_count')->default(1);
                $table->string('ip_address', 45)->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->unsignedBigInteger('read_by')->nullable();
                $table->timestamps();

                $table->index('action', 'activity_notifications_action_index');
                $table->index('actor_id', 'activity_notifications_actor_id_index');
                $table->index('actor_role', 'activity_notifications_actor_role_index');
                $table->index('created_at', 'activity_notifications_created_at_index');
                $table->index(['is_read', 'created_at'], 'activity_notifications_is_read_created_at_index');
                $table->index('is_read', 'activity_notifications_is_read_index');
                $table->index('module', 'activity_notifications_module_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_notifications');
    }
};
