<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerTracking extends Model
{
    protected $table = 'container_trackings';
    protected $primaryKey = 'container_tracking_id';
    protected $appends = ['id'];

    public function getIdAttribute()
    {
        return $this->attributes['container_tracking_id'] ?? ($this->attributes['id'] ?? null);
    }

    protected $fillable = [
        'container_tracking_id',
        'container_id',
        'container_number',
        'prefix',
        'status',
        'description',
        'tracked_at',
        'depot',
        'location',
        'voyage',
        'user',
        'is_current',
        'step_order',
        'extra_data',
    ];

    protected $casts = [
        'tracked_at' => 'datetime',
        'is_current' => 'boolean',
        'extra_data' => 'array',
    ];

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'container_id', 'container_id');
    }

    /**
     * Scope query by container prefix (e.g. 'ICCU')
     */
    public function scopePrefix($query, string $prefix)
    {
        return $query->where('prefix', strtoupper(trim($prefix)));
    }

    /**
     * Scope query by container number
     */
    public function scopeContainerNumber($query, string $number)
    {
        return $query->where('container_number', strtoupper(trim($number)));
    }
}
