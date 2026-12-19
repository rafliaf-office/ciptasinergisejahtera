<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WarehouseItem extends Model
{
    protected $table = 'warehouse_items';
    protected $primaryKey = 'item_id';

    protected $fillable = [
        'sku',
        'name',
        'customer_id',
        'customer_name',
        'category',
        'unit',
        'quantity',
        'min_stock',
        'weight_per_unit_kg',
        'volume_per_unit_cbm',
        'warehouse_id',
        'warehouse_location_id',
        'location_name',
        'batch_number',
        'received_date',
        'expiry_date',
        'unit_price',
        'status',
        'barcode',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'min_stock' => 'decimal:2',
        'weight_per_unit_kg' => 'decimal:2',
        'volume_per_unit_cbm' => 'decimal:4',
        'unit_price' => 'decimal:2',
        'received_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'warehouse_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(WarehouseLocation::class, 'warehouse_location_id', 'location_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(WarehouseMovement::class, 'warehouse_item_id', 'item_id');
    }

    /**
     * Total Estimasi Nilai Stok (Qty * Unit Price)
     */
    public function getTotalValueAttribute(): float
    {
        return (float) ($this->quantity * $this->unit_price);
    }

    /**
     * Total Bobot Stok (Qty * Weight per unit kg)
     */
    public function getTotalWeightKgAttribute(): float
    {
        return (float) ($this->quantity * $this->weight_per_unit_kg);
    }

    /**
     * Total Volume Kubikasi (Qty * Volume per unit CBM)
     */
    public function getTotalVolumeCbmAttribute(): float
    {
        return (float) ($this->quantity * $this->volume_per_unit_cbm);
    }

    /**
     * Status stok dinamis (In Stock, Low Stock, Out of Stock)
     */
    public function getComputedStatusAttribute(): string
    {
        if ($this->quantity <= 0) {
            return 'Out of Stock';
        }
        if ($this->quantity <= $this->min_stock) {
            return 'Low Stock';
        }
        return 'In Stock';
    }
}
