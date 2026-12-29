<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ContainerGrade extends Model
{
    protected $table = 'container_grade';
    protected $primaryKey = 'container_grade_id';

    protected $appends = ['grade_id', 'name', 'code'];

    protected $fillable = [
        'container_grade_id',
        'container_grade_slug',
        'container_grade_name',
        'container_grade_second_name',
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
        foreach (['container_grade_name', 'container_grade_second_name', 'name'] as $column) {
            $value = trim((string) ($this->attributes[$column] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    public function getNameAttribute(): ?string
    {
        return $this->getContainerGradeNameAttribute();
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

    public static function generateUniqueCode(string $name, ?int $ignoreId = null): string
    {
        $base = Str::upper(Str::slug(trim($name), '_'));
        if ($base === '') {
            $base = 'GRADE';
        }
        $base = substr($base, 0, 45);

        $code = $base;
        $counter = 2;

        while (
            static::query()
                ->where('container_grade_code', $code)
                ->when($ignoreId !== null, fn ($q) => $q->where('container_grade_id', '!=', $ignoreId))
                ->exists()
        ) {
            $suffix = "_{$counter}";
            $code = substr($base, 0, 50 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $code;
    }

    public static function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($source));
        if ($base === '') {
            $base = 'grade';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('container_grade_slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('container_grade_id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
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
