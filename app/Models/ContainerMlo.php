<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ContainerMlo extends Model
{
    protected $table = 'container_mlo';
    protected $primaryKey = 'mlo_id';

    protected $fillable = [
        'mlo_slug',
        'mlo_name',
        'mlo_second_name',
        'mlo_full_name',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(ContainerDetail::class, 'container_mlo_id', 'mlo_id');
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($name));
        if ($base === '') {
            $base = 'mlo';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('mlo_slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('mlo_id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
