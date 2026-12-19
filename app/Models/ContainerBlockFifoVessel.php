<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerBlockFifoVessel extends Model
{
    protected $table = 'container_block_fifo_vessels';
    protected $primaryKey = 'container_block_fifo_vessel_id';
    protected $appends = ['id'];

    public function getIdAttribute()
    {
        return $this->attributes['container_block_fifo_vessel_id'] ?? ($this->attributes['id'] ?? null);
    }

    protected $fillable = [
        'container_block_fifo_vessel_id',
        'container_block_id',
        'vessel_id',
        'vessel_name',
        'voyage_number',
        'discharge_date',
        'fifo_order',
        'strictness',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'container_block_id' => 'integer',
        'vessel_id' => 'integer',
        'discharge_date' => 'date',
        'fifo_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function block(): BelongsTo
    {
        return $this->belongsTo(ContainerBlock::class, 'container_block_id', 'container_block_id');
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(Vessel::class, 'vessel_id', 'vessel_id');
    }
}
