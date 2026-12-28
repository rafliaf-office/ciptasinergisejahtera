<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerDetail extends Model
{
    protected $table = 'container_detail';
    protected $primaryKey = 'container_detail_id';

    protected $fillable = [
        'container_id',
        'container_size_id',
        'container_ownership_id',
        'container_category_id',
        'container_grade_id',
        'container_mlo_id',
        'yard',
        'note',
    ];

    protected static function booted()
    {
        static::creating(function ($detail) {
            if (empty($detail->container_category_id) && !empty($detail->container_id)) {
                $container = Container::find($detail->container_id);
                if ($container) {
                    $detail->container_category_id = Container::resolveCategoryId($container->kepemilikan, $container->ownership);
                } else {
                    $detail->container_category_id = 4; // Default ICON / general
                }
            } elseif (empty($detail->container_category_id)) {
                $detail->container_category_id = 4;
            }

            if (array_key_exists('grade', $detail->attributes)) {
                if (empty($detail->container_grade_id)) {
                    $detail->container_grade_id = Container::resolveGradeId($detail->attributes['grade']);
                }
                unset($detail->attributes['grade']);
            }

            if (empty($detail->container_grade_id)) {
                $detail->container_grade_id = 2; // Default Grade A Biasa
            }

            if (empty($detail->container_ownership_id) || (int) $detail->container_ownership_id <= 0) {
                $detail->container_ownership_id = static::resolveValidOwnershipId($detail->container_id);
            }

            if (empty($detail->container_size_id)) {
                $detail->container_size_id = 1; // Default 20_GP
            }
        });

        static::saving(function ($detail) {
            if (array_key_exists('grade', $detail->attributes)) {
                if (empty($detail->container_grade_id)) {
                    $detail->container_grade_id = Container::resolveGradeId($detail->attributes['grade']);
                }
                unset($detail->attributes['grade']);
            }

            if (empty($detail->container_grade_id)) {
                $detail->container_grade_id = 2; // Default Grade A Biasa
            }

            if (empty($detail->container_ownership_id) || (int) $detail->container_ownership_id <= 0) {
                $detail->container_ownership_id = static::resolveValidOwnershipId($detail->container_id);
            }
            if (empty($detail->container_size_id)) {
                $detail->container_size_id = 1;
            }

            unset($detail->attributes['grade']);
        });
    }

    public static function resolveValidOwnershipId($containerId = null): ?int
    {
        if (!empty($containerId)) {
            $customerId = Container::where('container_id', $containerId)->value('customer_id');
            if (!empty($customerId)) {
                $byCustomer = ContainerOwnership::where('customer_id', $customerId)
                    ->orderBy('container_ownership_id')
                    ->value('container_ownership_id');
                if (!empty($byCustomer)) {
                    return (int) $byCustomer;
                }
            }
        }

        $firstValid = ContainerOwnership::orderBy('container_ownership_id')->value('container_ownership_id');
        return !empty($firstValid) ? (int) $firstValid : null;
    }

    public function getGradeAttribute(): string
    {
        return $this->gradeRelation?->container_grade_name ?? ($this->gradeRelation?->name ?? 'Grade A Biasa');
    }

    public function getContainerGradeNameAttribute(): string
    {
        return $this->gradeRelation?->container_grade_name ?? ($this->gradeRelation?->name ?? 'Grade A Biasa');
    }

    public function setGradeAttribute($value): void
    {
        unset($this->attributes['grade']);
        if (!empty($value)) {
            $this->attributes['container_grade_id'] = Container::resolveGradeId($value);
        }
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'container_id', 'container_id');
    }

    public function sizeRelation(): BelongsTo
    {
        return $this->belongsTo(ContainerSize::class, 'container_size_id', 'container_size_id');
    }

    public function ownership(): BelongsTo
    {
        return $this->belongsTo(ContainerOwnership::class, 'container_ownership_id', 'container_ownership_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ContainerCategory::class, 'container_category_id', 'container_category_id');
    }

    public function gradeRelation(): BelongsTo
    {
        return $this->belongsTo(ContainerGrade::class, 'container_grade_id', 'container_grade_id');
    }

    public function mloRelation(): BelongsTo
    {
        return $this->belongsTo(ContainerMlo::class, 'container_mlo_id', 'mlo_id');
    }
}
