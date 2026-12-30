<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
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
                $table->string('employment_type')->nullable(); // Full Time, Kontrak, Magang
                $table->string('experience_level')->nullable(); // Fresh Graduate, 1-3 Tahun, 3-5 Tahun, >5 Tahun
                $table->string('education')->nullable(); // SMA/SMK, D3, S1, S2
                $table->string('major')->nullable();
                $table->string('city')->nullable();
                $table->string('expected_salary')->nullable();
                $table->string('availability')->nullable(); // Segera, 1 Bulan Notice, 2 Minggu
                $table->string('resume_path')->nullable();
                $table->string('portfolio_url')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->text('cover_letter')->nullable();
                $table->enum('status', ['pending', 'reviewed', 'interview', 'accepted', 'rejected'])->default('pending');
                $table->text('admin_notes')->nullable();
                $table->timestamps();

                $table->index(['position', 'status']);
                $table->index('email');
                $table->index('created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
