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
                $table->bigIncrements('id');
                $table->unsignedBigInteger('actor_id')->nullable()->index();
                $table->string('actor_name', 120);
                $table->string('actor_email', 150)->nullable();
                $table->string('actor_role', 60)->nullable()->index();
                $table->string('action', 24)->index();
                $table->string('module', 80)->index();
                $table->string('title', 255);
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
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->unsignedBigInteger('read_by')->nullable();
                $table->timestamps();

                $table->index(['is_read', 'created_at']);
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_notifications');
    }
};
