<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerLoloDetail extends Model
{
    protected $table = 'container_lolo_detail';
    protected $primaryKey = 'lolo_detail_id';

    protected $fillable = [
        'lolo_id',
        'container_id',
        'size',
        'container_grade_id',
        'container_ownership_id',
        'container_category_id',
        'status',
        'tonase',
        'seal',
    ];

    protected $casts = [
        'lolo_id' => 'integer',
        'container_id' => 'integer',
        'container_grade_id' => 'integer',
        'container_ownership_id' => 'integer',
        'container_category_id' => 'integer',
    ];

    public function lolo(): BelongsTo
    {
        return $this->belongsTo(ContainerLolo::class, 'lolo_id', 'lolo_id');
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'container_id', 'container_id');
    }
}
