<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vessel extends Model
{
    protected $table = 'vessel';
    protected $primaryKey = 'vessel_id';

    protected $fillable = [
        'customer_id',
        'vessel_name',
        'call_sign',
        'imo_number',
        'flag',
        'vessel_type',
        'capacity_teus',
        'grt',
        'dwt',
        'loa',
        'beam',
        'draft',
        'built_year',
        'route_service',
        'shipping_agent',
        'status',
        'notes',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }
}
