<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseMovement extends Model
{
    protected $table = 'warehouse_movements';
    protected $primaryKey = 'movement_id';

    protected $fillable = [
        'movement_number',
        'type',
        'customer_id',
        'customer_name',
        'warehouse_item_id',
        'item_name',
        'sku',
        'warehouse_id',
        'location_from',
        'location_to',
        'quantity',
        'unit',
        'reference_no',
        'driver_name',
        'truck_number',
        'movement_date',
        'pic_operator',
        'status',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'movement_date' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(WarehouseItem::class, 'warehouse_item_id', 'item_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'warehouse_id');
    }
}
