<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ContainerBlock extends Model
{
    protected $table = 'container_block';
    protected $primaryKey = 'container_block_id';
    protected $appends = ['id'];

    public function getIdAttribute()
    {
        return $this->attributes['container_block_id'] ?? ($this->attributes['id'] ?? null);
    }

    protected $fillable = [
        'container_block_id',
        'container_yard_id',
        'block_code',
        'name',
        'category_type',
        'slots',
        'rows',
        'ground_capacity',
        'max_tier',
        'total_capacity',
        'color_theme',
        'description',
        'is_active',
        'is_fifo_active',
        'fifo_rule_mode',
        'fifo_priority_level',
        'fifo_strictness',
        'fifo_buffer_tolerance',
        'fifo_notes',
    ];

    protected $casts = [
        'slots' => 'integer',
        'rows' => 'integer',
        'ground_capacity' => 'integer',
        'max_tier' => 'integer',
        'total_capacity' => 'integer',
        'is_active' => 'boolean',
        'is_fifo_active' => 'boolean',
        'fifo_priority_level' => 'integer',
        'fifo_buffer_tolerance' => 'integer',
    ];

    public function yard(): BelongsTo
    {
        return $this->belongsTo(ContainerYard::class, 'container_yard_id', 'container_yard_id');
    }

    public function plots(): HasMany
    {
        return $this->hasMany(ContainerBlockPlot::class, 'container_block_id', 'container_block_id')->orderBy('discharge_date', 'desc');
    }

    public function fifoVessels(): HasMany
    {
        return $this->hasMany(ContainerBlockFifoVessel::class, 'container_block_id', 'container_block_id')
            ->orderBy('fifo_order', 'asc')
            ->orderBy('discharge_date', 'asc');
    }

    public function activePlot(): HasOne
    {
        return $this->hasOne(ContainerBlockPlot::class, 'container_block_id', 'container_block_id')
            ->where('plot_status', 'Active')
            ->latest('discharge_date');
    }

    /**
     * Detail penempatan kontainer spesifik per slot, row, tier di blok ini.
     */
    public function blockDetails(): HasMany
    {
        return $this->hasMany(ContainerBlockDetail::class, 'container_block_id', 'container_block_id');
    }

    /**
     * Alias ke blockDetails (posisi kontainer kini disimpan di container_block_detail).
     */
    public function containerDetails(): HasMany
    {
        return $this->blockDetails();
    }
}

