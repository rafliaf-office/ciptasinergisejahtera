<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerContainerCategory extends Model
{
    protected $table = 'customer_container_categories';

    protected $fillable = [
        'customer_id',
        'category_id',
        'custom_code',
        'custom_name',
        'rate_lolo_20ft',
        'rate_lolo_40ft',
        'free_time_days',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rate_lolo_20ft' => 'decimal:2',
        'rate_lolo_40ft' => 'decimal:2',
        'free_time_days' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ContainerCategory::class, 'category_id', 'container_category_id');
    }
}
