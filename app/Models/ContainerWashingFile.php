<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerWashingFile extends Model
{
    protected $table = 'container_washing_file';
    protected $primaryKey = 'container_washing_file_id';

    protected $fillable = [
        'container_washing_id',
        'stage',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    protected $casts = [
        'container_washing_id' => 'integer',
        'file_size' => 'integer',
    ];

    public function containerWashing(): BelongsTo
    {
        return $this->belongsTo(ContainerWashing::class, 'container_washing_id', 'container_washing_id');
    }
}
