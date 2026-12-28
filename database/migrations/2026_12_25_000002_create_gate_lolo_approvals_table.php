<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gate_lolo_approvals')) {
            return;
        }

        Schema::create('gate_lolo_approvals', function (Blueprint $table) {
            $table->bigIncrements('approval_id');
            $table->unsignedBigInteger('lolo_id')->index();
            $table->string('action_type', 20)->index(); // 'edit' | 'delete'
            $table->string('status', 20)->default('pending')->index(); // 'pending' | 'approved' | 'rejected' | 'used'
            $table->unsignedBigInteger('requested_by')->index();
            $table->string('requested_by_name', 120);
            $table->text('reason');
            $table->string('lolo_snapshot_label', 255)->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->string('reviewed_by_name', 120)->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            $table->index(['lolo_id', 'requested_by', 'action_type', 'status'], 'idx_gate_lolo_approval_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_lolo_approvals');
    }
};
