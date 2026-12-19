<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class CustomerContract extends Model
{
    protected $table = 'customer_contracts';
    protected $primaryKey = 'id';

    protected $fillable = [
        'contract_number',
        'title',
        'customer_id',
        'customer_name',
        'contract_type',
        'start_date',
        'end_date',
        'duration_months',
        'auto_renewal',
        'status',
        'payment_terms',
        'deposit_amount',
        'credit_limit',
        'free_storage_days',
        'billing_cycle',
        'currency',
        'pic_name',
        'pic_contact',
        'document_file',
        'document_name',
        'document_size',
        'terms_and_conditions',
        'notes',
        'rates_data',
    ];

    protected $casts = [
        'rates_data' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'auto_renewal' => 'boolean',
        'deposit_amount' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'free_storage_days' => 'integer',
        'duration_months' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    /**
     * Sisa hari masa berlaku kontrak
     */
    public function getRemainingDaysAttribute(): int
    {
        if (!$this->end_date) return 0;
        $now = Carbon::now()->startOfDay();
        $end = Carbon::parse($this->end_date)->startOfDay();
        return (int) $now->diffInDays($end, false);
    }

    /**
     * Hitung status otomatis berdasarkan tanggal jika status bukan draft / terminated
     */
    public function getComputedStatusAttribute(): string
    {
        if (in_array($this->status, ['draft', 'terminated'])) {
            return $this->status;
        }

        $remaining = $this->remaining_days;
        if ($remaining < 0) {
            return 'expired';
        } elseif ($remaining <= 30) {
            return 'expiring_soon';
        }
        return 'active';
    }
}
