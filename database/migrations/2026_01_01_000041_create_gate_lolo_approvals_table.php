<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('gate_lolo_approvals')) {
            Schema::create('gate_lolo_approvals', function (Blueprint $table) {
                $table->bigIncrements('approval_id');
                $table->unsignedBigInteger('lolo_id');
                $table->string('action_type', 20);
                $table->string('status', 20)->default('pending');
                $table->unsignedBigInteger('requested_by');
                $table->string('requested_by_name', 120);
                $table->text('reason');
                $table->string('lolo_snapshot_label')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->string('reviewed_by_name', 120)->nullable();
                $table->text('review_note')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamp('used_at')->nullable();
                $table->timestamps();

                $table->index('action_type', 'gate_lolo_approvals_action_type_index');
                $table->index('lolo_id', 'gate_lolo_approvals_lolo_id_index');
                $table->index('requested_by', 'gate_lolo_approvals_requested_by_index');
                $table->index('status', 'gate_lolo_approvals_status_index');
                $table->index(['lolo_id', 'requested_by', 'action_type', 'status'], 'idx_gate_lolo_approval_lookup');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_lolo_approvals');
    }
};
