<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'content',
        'thumbnail',
        'author_id',
        'author_name',
        'status',
        'is_featured',
        'views_count',
        'tags',
        'read_time',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    /**
     * Relasi ke pembuat artikel (User)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'user_id');
    }

    /**
     * Scope untuk berita yang dipublikasikan
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where(function ($q) {
                         $q->whereNull('published_at')
                           ->orWhere('published_at', '<=', now());
                     });
    }

    /**
     * Scope berita utama / spotlight
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope filter kategori
     */
    public function scopeCategory($query, $category)
    {
        if (!empty($category) && $category !== 'all' && $category !== 'Semua') {
            return $query->where('category', $category);
        }
        return $query;
    }

    /**
     * Scope pencarian judul, ringkasan, atau isi
     */
    public function scopeSearch($query, $term)
    {
        if (!empty($term)) {
            $term = trim($term);
            return $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('summary', 'like', "%{$term}%")
                  ->orWhere('content', 'like', "%{$term}%")
                  ->orWhere('tags', 'like', "%{$term}%")
                  ->orWhere('category', 'like', "%{$term}%");
            });
        }
        return $query;
    }

    /**
     * Format tanggal terbit dalam Bahasa Indonesia
     */
    public function getFormattedDateAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at ?? now();
        
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return $date->format('d') . ' ' . ($months[(int)$date->format('m')] ?? $date->format('F')) . ' ' . $date->format('Y');
    }

    /**
     * Accessor untuk Thumbnail URL
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail)) {
            if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
                return $this->thumbnail;
            }
            if (Str::startsWith($this->thumbnail, 'storage/') || Str::startsWith($this->thumbnail, 'uploads/')) {
                return asset($this->thumbnail);
            }
            return asset('storage/' . $this->thumbnail);
        }

        // Default fallbacks based on category
        return match ($this->category) {
            'Teknologi' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
            'Operasional' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80',
            'Pengumuman' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80',
            'CSR & Acara' => 'https://images.unsplash.com/photo-1511556532299-8f662fc26c06?auto=format&fit=crop&w=1200&q=80',
            'Panduan' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
            default => 'https://images.unsplash.com/photo-1506015391300-4802dc74de2e?auto=format&fit=crop&w=1200&q=80'
        };
    }

    /**
     * Warna badge kategori
     */
    public function getCategoryColorAttribute(): array
    {
        return match ($this->category) {
            'Operasional' => [
                'bg' => 'bg-blue-50 text-blue-700 border-blue-200',
                'pill' => 'bg-blue-600 text-white',
                'dot' => 'bg-blue-500',
                'icon' => 'fa-boxes-stacked'
            ],
            'Pengumuman' => [
                'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                'pill' => 'bg-amber-600 text-white',
                'dot' => 'bg-amber-500',
                'icon' => 'fa-bullhorn'
            ],
            'Teknologi' => [
                'bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                'pill' => 'bg-indigo-600 text-white',
                'dot' => 'bg-indigo-500',
                'icon' => 'fa-microchip'
            ],
            'CSR & Acara' => [
                'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'pill' => 'bg-emerald-600 text-white',
                'dot' => 'bg-emerald-500',
                'icon' => 'fa-leaf'
            ],
            'Panduan' => [
                'bg' => 'bg-purple-50 text-purple-700 border-purple-200',
                'pill' => 'bg-purple-600 text-white',
                'dot' => 'bg-purple-500',
                'icon' => 'fa-book-open'
            ],
            default => [
                'bg' => 'bg-sky-50 text-sky-700 border-sky-200',
                'pill' => 'bg-sky-600 text-white',
                'dot' => 'bg-sky-500',
                'icon' => 'fa-newspaper'
            ]
        };
    }

    /**
     * Tags dalam bentuk array
     */
    public function getTagsArrayAttribute(): array
    {
        if (empty($this->tags)) return [];
        return array_map('trim', explode(',', $this->tags));
    }
}
