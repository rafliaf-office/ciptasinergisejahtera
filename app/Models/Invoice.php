<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Invoice extends Model
{
    protected $table = 'invoices';
    protected $primaryKey = 'invoice_id';

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'customer_name',
        'customer_code',
        'contract_id',
        'invoice_type',
        'issue_date',
        'due_date',
        'status',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'tax_mode',
        'discount_amount',
        'grand_total',
        'paid_amount',
        'paid_at',
        'payment_method',
        'payment_reference',
        'payment_terms',
        'notes',
        'terms_and_conditions',
        'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(CustomerContract::class, 'contract_id', 'id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id', 'invoice_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class, 'invoice_id', 'invoice_id');
    }

    public function getIsOverdueAttribute(): bool
    {
        if ($this->status === 'paid' || $this->status === 'cancelled') {
            return false;
        }
        if (!$this->due_date) {
            return false;
        }
        return Carbon::now()->startOfDay()->gt(Carbon::parse($this->due_date)->startOfDay());
    }

    public function getDaysOverdueAttribute(): int
    {
        if (!$this->is_overdue) {
            return 0;
        }
        return (int) Carbon::parse($this->due_date)->startOfDay()->diffInDays(Carbon::now()->startOfDay());
    }
}
