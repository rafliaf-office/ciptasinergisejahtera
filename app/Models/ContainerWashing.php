<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContainerWashing extends Model
{
    protected $table = 'container_washing';
    protected $primaryKey = 'container_washing_id';

    protected $fillable = [
        'container_id',
        'pic_washing_id',
        'type_washing',
        'type_cleaning',
        'washing_date',
    ];

    protected $casts = [
        'washing_date' => 'datetime',
    ];

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'container_id', 'container_id');
    }

    public function picWashing(): BelongsTo
    {
        return $this->belongsTo(UserWashing::class, 'pic_washing_id', 'user_washing_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ContainerWashingFile::class, 'container_washing_id', 'container_washing_id')
            ->orderByDesc('container_washing_file_id');
    }
}
