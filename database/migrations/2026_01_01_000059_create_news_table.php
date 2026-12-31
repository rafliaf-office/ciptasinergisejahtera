<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('news')) {
            Schema::create('news', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug');
                $table->string('category')->default('Operasional');
                $table->text('summary');
                $table->longText('content');
                $table->string('thumbnail')->nullable();
                $table->unsignedBigInteger('author_id')->nullable();
                $table->string('author_name')->nullable()->default('Admin Depo CSS');
                $table->enum('status', ['published', 'draft', 'archived'])->default('published');
                $table->boolean('is_featured')->default(false);
                $table->unsignedInteger('views_count')->default(0);
                $table->string('tags')->nullable();
                $table->string('read_time')->nullable()->default('3 min baca');
                $table->timestamp('published_at')->nullable();
                $table->timestamps();

                $table->index('author_id', 'news_author_id_index');
                $table->index('category', 'news_category_index');
                $table->index('is_featured', 'news_is_featured_index');
                $table->unique('slug', 'news_slug_unique');
                $table->index(['status', 'published_at'], 'news_status_published_at_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
