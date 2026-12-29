<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'customer_id';

    protected $fillable = [
        'user_id',
        'customer_code',
        'name',
        'short_name',
        'pic_name',
        'email',
        'phone',
        'city',
        'address',
        'status',
        'contract_number',
        'notes',
    ];

    public function getHashIdAttribute(): string
    {
        return \App\Services\IdEncryptionHelper::encrypt($this->customer_id ?? $this->id);
    }

    public function getEncryptedIdAttribute(): string
    {
        return \App\Services\IdEncryptionHelper::encrypt($this->customer_id ?? $this->id);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function containers(): HasMany
    {
        return $this->hasMany(Container::class, 'customer_id', 'customer_id');
    }

    public function containerOwnerships(): HasMany
    {
        return $this->hasMany(ContainerOwnership::class, 'customer_id', 'customer_id');
    }

    public function vessels(): HasMany
    {
        return $this->hasMany(Vessel::class, 'customer_id', 'customer_id');
    }

    public function containerCategories(): HasMany
    {
        return $this->hasMany(CustomerContainerCategory::class, 'customer_id', 'customer_id');
    }

    public function containerGrades(): HasMany
    {
        return $this->hasMany(CustomerContainerGrade::class, 'customer_id', 'customer_id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(CustomerContract::class, 'customer_id', 'customer_id');
    }

    public function warehouseItems(): HasMany
    {
        return $this->hasMany(WarehouseItem::class, 'customer_id', 'customer_id');
    }

    public function warehouseLeases(): HasMany
    {
        return $this->hasMany(WarehouseLease::class, 'customer_id', 'customer_id');
    }

    public function warehouseMovements(): HasMany
    {
        return $this->hasMany(WarehouseMovement::class, 'customer_id', 'customer_id');
    }
}
