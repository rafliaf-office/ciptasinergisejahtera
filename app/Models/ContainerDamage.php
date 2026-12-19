<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerDamage extends Model
{
    protected $table = 'container_damage';
    protected $primaryKey = 'container_damage_id';

    protected $fillable = [
        'container_lolo_id',
    ];

    protected $casts = [
        'container_lolo_id' => 'integer',
    ];

    public function lolo(): BelongsTo
    {
        return $this->belongsTo(ContainerLolo::class, 'container_lolo_id', 'lolo_id');
    }
}
