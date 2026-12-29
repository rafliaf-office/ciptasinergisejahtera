<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerContainerGrade extends Model
{
    protected $table = 'customer_container_grades';

    protected $fillable = [
        'customer_id',
        'grade_id',
        'custom_code',
        'custom_name',
        'criteria',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(ContainerGrade::class, 'grade_id', 'container_grade_id');
    }
}
