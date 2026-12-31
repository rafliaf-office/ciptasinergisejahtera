<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('job_applications')) {
            Schema::create('job_applications', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->string('email');
                $table->string('phone');
                $table->string('position');
                $table->string('department')->nullable();
                $table->string('employment_type')->nullable();
                $table->string('experience_level')->nullable();
                $table->string('education')->nullable();
                $table->string('major')->nullable();
                $table->string('city')->nullable();
                $table->string('expected_salary')->nullable();
                $table->string('availability')->nullable();
                $table->string('resume_path')->nullable();
                $table->string('portfolio_url')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->text('cover_letter')->nullable();
                $table->enum('status', ['pending', 'reviewed', 'interview', 'accepted', 'rejected'])->default('pending');
                $table->text('admin_notes')->nullable();
                $table->timestamps();

                $table->index('created_at', 'job_applications_created_at_index');
                $table->index('email', 'job_applications_email_index');
                $table->index(['position', 'status'], 'job_applications_position_status_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
