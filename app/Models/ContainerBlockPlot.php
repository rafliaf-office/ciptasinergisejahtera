<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerBlockPlot extends Model
{
    protected $table = 'container_block_plots';
    protected $primaryKey = 'container_block_plot_id';
    protected $appends = ['id'];

    public function getIdAttribute()
    {
        return $this->attributes['container_block_plot_id'] ?? ($this->attributes['id'] ?? null);
    }

    protected $fillable = [
        'container_block_plot_id',
        'container_block_id',
        'vessel_id',
        'vessel_name',
        'voyage_number',
        'shipment_number',
        'discharge_date',
        'assigned_slots',
        'target_teus',
        'current_teus',
        'plot_status',
        'notes',
    ];

    protected $casts = [
        'discharge_date' => 'date',
        'target_teus' => 'integer',
        'current_teus' => 'integer',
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
