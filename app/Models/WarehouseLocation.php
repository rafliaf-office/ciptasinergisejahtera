<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WarehouseLocation extends Model
{
    protected $table = 'warehouse_locations';
    protected $primaryKey = 'location_id';

    protected $fillable = [
        'warehouse_id',
        'zone_code',
        'rack_code',
        'level_code',
        'bin_code',
        'slot_type',
        'max_weight_kg',
        'capacity_pallet',
        'current_occupancy',
        'status',
        'customer_id',
        'notes',
    ];

    protected $casts = [
        'max_weight_kg' => 'decimal:2',
        'capacity_pallet' => 'integer',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'warehouse_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(WarehouseItem::class, 'warehouse_location_id', 'location_id');
    }

    /**
     * Label lengkap lokasi rak
     */
    public function getFullLocationNameAttribute(): string
    {
        $parts = [];
        if ($this->warehouse) $parts[] = $this->warehouse->code;
        $parts[] = $this->zone_code;
        $parts[] = $this->rack_code;
        if ($this->level_code) $parts[] = $this->level_code;
        if ($this->bin_code) $parts[] = $this->bin_code;

        return implode(' - ', $parts);
    }
}
