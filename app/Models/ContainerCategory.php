<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContainerCategory extends Model
{
    protected $table = 'container_categories';
    protected $primaryKey = 'container_category_id';

    protected $appends = ['category_id'];

    protected $fillable = [
        'container_category_code',
        'container_category_name',
        'container_category_type',
        'description',
        'color',
        'is_active',
        'sort_order',
        'customer_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'customer_id' => 'integer',
    ];

    public function getCategoryIdAttribute()
    {
        return $this->attributes['container_category_id'] ?? null;
    }

    public function getCodeAttribute()
    {
        return $this->attributes['container_category_code'] ?? ($this->attributes['code'] ?? null);
    }

    public function getNameAttribute()
    {
        return $this->attributes['container_category_name'] ?? ($this->attributes['name'] ?? null);
    }

    public function getTypeAttribute()
    {
        return $this->attributes['container_category_type'] ?? ($this->attributes['type'] ?? 'general');
    }

    public function details(): HasMany
    {
        return $this->hasMany(ContainerDetail::class, 'container_category_id', 'container_category_id');
    }

    public function containers()
    {
        return $this->hasManyThrough(
            Container::class,
            ContainerDetail::class,
            'container_category_id',
            'container_id',
            'container_category_id',
            'container_id'
        );
    }

    public function customerCategories(): HasMany
    {
        return $this->hasMany(CustomerContainerCategory::class, 'category_id', 'container_category_id');
    }
}
