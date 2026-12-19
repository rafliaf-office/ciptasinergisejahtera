<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tariff extends Model
{
    protected $table = 'tariffs';

    protected $fillable = [
        'tariff_code',
        'service_name',
        'category',
        'size_type',
        'unit',
        'rate',
        'free_days',
        'currency',
        'description',
        'is_active',
        'customer_id',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'free_days' => 'integer',
        'is_active' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function getFormattedRateAttribute(): string
    {
        return 'Rp ' . number_format((float)$this->rate, 0, ',', '.');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'lolo' => 'LOLO Container',
            'storage_container' => 'Storage Container',
            'gudang' => 'Gudang',
            'storage_gudang' => 'Storage Gudang',
            'washing' => 'Washing Kontainer',
            'repair' => 'Repair & Maintenance',
            'other' => 'Lain-lain',
            default => ucfirst(str_replace('_', ' ', $this->category)),
        };
    }

    public function getCategoryBadgeAttribute(): string
    {
        return match ($this->category) {
            'lolo' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'storage_container' => 'bg-blue-50 text-blue-700 border-blue-200',
            'gudang' => 'bg-orange-50 text-orange-700 border-orange-200',
            'storage_gudang' => 'bg-purple-50 text-purple-700 border-purple-200',
            'washing' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
            'repair' => 'bg-amber-50 text-amber-700 border-amber-200',
            'other' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            default => 'bg-gray-50 text-gray-700 border-gray-200',
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match ($this->category) {
            'lolo' => 'fa-truck-ramp-box',
            'storage_container' => 'fa-cubes-stacked',
            'gudang' => 'fa-boxes-packing',
            'storage_gudang' => 'fa-warehouse',
            'washing' => 'fa-shower',
            'repair' => 'fa-wrench',
            'other' => 'fa-sliders',
            default => 'fa-tag',
        };
    }
}
