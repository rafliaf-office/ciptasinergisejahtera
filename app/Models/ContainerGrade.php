<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContainerGrade extends Model
{
    protected $table = 'container_grade';
    protected $primaryKey = 'container_grade_id';

    protected $appends = ['grade_id', 'name', 'code'];

    protected $fillable = [
        'container_grade_id',
        'container_grade_name',
        'container_grade_code',
        'name',
        'code',
        'badge_color',
        'criteria',
        'description',
        'is_active',
        'sort_order',
        'customer_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getGradeIdAttribute()
    {
        return $this->attributes['container_grade_id'] ?? null;
    }

    public function getContainerGradeNameAttribute(): ?string
    {
        return $this->attributes['container_grade_name'] ?? ($this->attributes['name'] ?? null);
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['container_grade_name'] ?? ($this->attributes['name'] ?? null);
    }

    public function setContainerGradeNameAttribute($value): void
    {
        $this->attributes['container_grade_name'] = $value;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['container_grade_name'] = $value;
    }

    public function getContainerGradeCodeAttribute(): ?string
    {
        return $this->attributes['container_grade_code'] ?? ($this->attributes['code'] ?? null);
    }

    public function getCodeAttribute(): ?string
    {
        return $this->attributes['container_grade_code'] ?? ($this->attributes['code'] ?? null);
    }

    public function setContainerGradeCodeAttribute($value): void
    {
        $this->attributes['container_grade_code'] = $value;
    }

    public function setCodeAttribute($value): void
    {
        $this->attributes['container_grade_code'] = $value;
    }

    public function details(): HasMany
    {
        return $this->hasMany(ContainerDetail::class, 'container_grade_id', 'container_grade_id');
    }

    public function containers()
    {
        return $this->hasManyThrough(
            Container::class,
            ContainerDetail::class,
            'container_grade_id',
            'container_id',
            'container_grade_id',
            'container_id'
        );
    }

    public function customerGrades(): HasMany
    {
        return $this->hasMany(CustomerContainerGrade::class, 'grade_id', 'container_grade_id');
    }
}
