<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContainerYard extends Model
{
    protected $table = 'container_yard';
    protected $primaryKey = 'container_yard_id';

    protected $appends = ['id'];

    public function getIdAttribute()
    {
        return $this->attributes['container_yard_id'] ?? null;
    }

    protected $fillable = [
        'container_yard_id',
        'yard_code',
        'name',
        'block_range',
        'container_type',
        'total_area_m2',
        'dimension_info',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function blocks(): HasMany
    {
        return $this->hasMany(ContainerBlock::class, 'container_yard_id', 'container_yard_id')->orderBy('block_code', 'asc');
    }
}
