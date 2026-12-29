<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerBlockDetail extends Model
{
    protected $table = 'container_block_detail';
    protected $primaryKey = 'container_block_detail_id';
    public $timestamps = false;
    protected $appends = ['id'];

    public function getIdAttribute()
    {
        return $this->attributes['container_block_detail_id'] ?? null;
    }

    protected $fillable = [
        'container_block_detail_id',
        'container_block_id',
        'container_id',
        'slot',
        'row',
        'tier',
    ];

    protected $casts = [
        'container_block_detail_id' => 'integer',
        'container_block_id' => 'integer',
        'container_id' => 'integer',
    ];

    public function block(): BelongsTo
    {
        return $this->belongsTo(ContainerBlock::class, 'container_block_id', 'container_block_id');
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'container_id', 'container_id');
    }

    public function getCoordinateAttribute(): string
    {
        return "Slot {$this->slot} • Row {$this->row} • Tier {$this->tier}";
    }
}

