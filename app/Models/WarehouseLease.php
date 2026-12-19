<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class WarehouseLease extends Model
{
    protected $table = 'warehouse_leases';
    protected $primaryKey = 'lease_id';

    protected $fillable = [
        'lease_number',
        'title',
        'customer_id',
        'customer_name',
        'warehouse_id',
        'warehouse_name',
        'zone_or_space_name',
        'lease_type',
        'allocated_area_m2',
        'allocated_pallet_count',
        'start_date',
        'end_date',
        'billing_period',
        'rate_per_unit',
        'total_rate',
        'deposit_amount',
        'status',
        'payment_status',
        'auto_renewal',
        'pic_name',
        'pic_phone',
        'terms_and_conditions',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'allocated_area_m2' => 'decimal:2',
        'allocated_pallet_count' => 'integer',
        'rate_per_unit' => 'decimal:2',
        'total_rate' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'auto_renewal' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'warehouse_id');
    }

    /**
     * Sisa hari masa sewa aktif
     */
    public function getRemainingDaysAttribute(): int
    {
        if (!$this->end_date) return 0;
        $now = Carbon::now()->startOfDay();
        $end = Carbon::parse($this->end_date)->startOfDay();
        return (int) $now->diffInDays($end, false);
    }

    /**
     * Status Badge Color & Text
     */
    public function getStatusBadgeAttribute(): array
    {
        $remaining = $this->remaining_days;

        if ($this->status === 'Dibatalkan') {
            return ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => 'Dibatalkan'];
        }
        if ($this->status === 'Selesai' || $remaining < 0) {
            return ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'border' => 'border-gray-300', 'label' => 'Selesai / Expired'];
        }
        if ($remaining <= 14) {
            return ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'label' => "Hampir Berakhir ({$remaining} hr)"];
        }
        return ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => 'Aktif'];
    }
}
