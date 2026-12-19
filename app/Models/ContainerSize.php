<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContainerSize extends Model
{
    protected $table = 'container_size';
    protected $primaryKey = 'container_size_id';

    protected $fillable = [
        'code',
        'name',
        'size_category',
        'iso_type_code',
        'teus',
        'length_ft',
        'width_ft',
        'height_ft',
        'external_dimensions',
        'internal_dimensions',
        'door_opening',
        'max_gross_weight',
        'tare_weight',
        'tare_weight_ton',
        'max_payload',
        'cubic_capacity_cbm',
        'cargo_suitability',
        'handling_notes',
        'description',
        'badge_color',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'teus' => 'float',
        'tare_weight_ton' => 'float',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Relasi ke container_detail yang menggunakan ukuran ini.
     */
    public function containerDetails(): HasMany
    {
        return $this->hasMany(ContainerDetail::class, 'container_size_id', 'container_size_id');
    }

    /**
     * Relasi ke kontainer melalui container_detail.
     */
    public function containers()
    {
        return $this->hasManyThrough(
            Container::class,
            ContainerDetail::class,
            'container_size_id',
            'container_id',
            'container_size_id',
            'container_id'
        );
    }
}

