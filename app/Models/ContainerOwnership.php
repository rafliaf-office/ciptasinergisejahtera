<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContainerOwnership extends Model
{
    protected $table = 'container_ownership';
    protected $primaryKey = 'container_ownership_id';

    protected $fillable = [
        'customer_id',
        'ownership_name',
        'ownership_name_2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(ContainerDetail::class, 'container_ownership_id', 'container_ownership_id');
    }

    public function containers()
    {
        return $this->hasManyThrough(
            Container::class,
            ContainerDetail::class,
            'container_ownership_id',
            'container_id',
            'container_ownership_id',
            'container_id'
        );
    }
}
