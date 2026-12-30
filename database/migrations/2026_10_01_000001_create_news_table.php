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
        if (!Schema::hasTable('news')) {
            Schema::create('news', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('Operasional'); // Operasional, Pengumuman, Teknologi, CSR & Acara, Panduan
                $table->text('summary');
                $table->longText('content');
                $table->string('thumbnail')->nullable();
                $table->unsignedBigInteger('author_id')->nullable()->index();
                $table->string('author_name')->nullable()->default('Admin Depo CSS');
                $table->enum('status', ['published', 'draft', 'archived'])->default('published');
                $table->boolean('is_featured')->default(false);
                $table->unsignedInteger('views_count')->default(0);
                $table->string('tags')->nullable();
                $table->string('read_time')->nullable()->default('3 min baca');
                $table->timestamp('published_at')->nullable();
                $table->timestamps();

                $table->index(['status', 'published_at']);
                $table->index('category');
                $table->index('is_featured');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
