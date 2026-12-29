<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    protected $table = 'warehouses';
    protected $primaryKey = 'warehouse_id';

    protected $fillable = [
        'code',
        'name',
        'type',
        'city',
        'address',
        'total_area_m2',
        'total_volume_cbm',
        'max_pallet_capacity',
        'pic_name',
        'pic_phone',
        'status',
        'description',
    ];

    protected $casts = [
        'total_area_m2' => 'decimal:2',
        'total_volume_cbm' => 'decimal:2',
        'max_pallet_capacity' => 'integer',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(WarehouseLocation::class, 'warehouse_id', 'warehouse_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(WarehouseItem::class, 'warehouse_id', 'warehouse_id');
    }

    public function leases(): HasMany
    {
        return $this->hasMany(WarehouseLease::class, 'warehouse_id', 'warehouse_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(WarehouseMovement::class, 'warehouse_id', 'warehouse_id');
    }

    /**
     * Hitung Utilisasi / Okupansi Gudang berdasarkan kapasitas pallet
     */
    public function getOccupancyPercentageAttribute(): float
    {
        if ($this->max_pallet_capacity <= 0) return 0;
        
        // Cek jumlah pallet yang terisi di storage/locations atau lease
        $occupiedSlots = $this->locations()->whereIn('current_occupancy', ['full', 'partial'])->count();
        $totalSlots = $this->locations()->count();
        
        if ($totalSlots > 0) {
            return round(($occupiedSlots / $totalSlots) * 100, 1);
        }

        // Fallback berdasarkan total luas yang disewa
        $leasedArea = $this->leases()->where('status', 'Aktif')->sum('allocated_area_m2');
        if ($this->total_area_m2 > 0 && $leasedArea > 0) {
            return min(100, round(($leasedArea / $this->total_area_m2) * 100, 1));
        }

        return 0;
    }
}
