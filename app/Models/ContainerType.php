<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContainerType extends Model
{
    protected $table = 'container_size';
    protected $primaryKey = 'container_size_id';

    protected $fillable = [
        'code',
        'name',
        'size_category',
        'iso_type_code',
        'teus',
        'length_ft',
        'width_ft',
        'height_ft',
        'external_dimensions',
        'internal_dimensions',
        'door_opening',
        'max_gross_weight',
        'tare_weight',
        'tare_weight_ton',
        'max_payload',
        'cubic_capacity_cbm',
        'cargo_suitability',
        'handling_notes',
        'description',
        'badge_color',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'teus' => 'float',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'type_id',
        'id',
        'live_total',
        'live_empty',
        'live_full',
        'live_out',
        'live_active_yard',
        'live_teus',
        'db_stats',
    ];

    public function getTypeIdAttribute()
    {
        return $this->attributes['container_size_id'] ?? null;
    }

    public function getIdAttribute()
    {
        return $this->attributes['container_size_id'] ?? null;
    }

    public function getLiveTotalAttribute()
    {
        return $this->attributes['live_total'] ?? ($this->db_stats['total'] ?? 0);
    }

    public function getLiveEmptyAttribute()
    {
        return $this->attributes['live_empty'] ?? ($this->db_stats['empty'] ?? 0);
    }

    public function getLiveFullAttribute()
    {
        return $this->attributes['live_full'] ?? ($this->db_stats['full'] ?? 0);
    }

    public function getLiveOutAttribute()
    {
        return $this->attributes['live_out'] ?? ($this->db_stats['out'] ?? 0);
    }

    public function getLiveActiveYardAttribute()
    {
        return $this->attributes['live_active_yard'] ?? ($this->db_stats['active_in_yard'] ?? 0);
    }

    public function getLiveTeusAttribute()
    {
        return $this->attributes['live_teus'] ?? ($this->db_stats['total_teus'] ?? 0);
    }

    public function details(): HasMany
    {
        return $this->hasMany(ContainerDetail::class, 'container_size_id', 'container_size_id');
    }

    public static function generateUniqueCode(string $name, ?int $ignoreId = null): string
    {
        $base = Str::upper(Str::slug(trim($name), '_'));
        if ($base === '') {
            $base = 'SIZE';
        }
        $base = substr($base, 0, 45);

        $code = $base;
        $counter = 2;

        while (
            static::query()
                ->where('code', $code)
                ->when($ignoreId !== null, fn ($q) => $q->where('container_size_id', '!=', $ignoreId))
                ->exists()
        ) {
            $suffix = "_{$counter}";
            $code = substr($base, 0, 50 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $code;
    }

    /**
     * Query builder to get matching containers in DB via container_detail.container_size_id FK
     */
    public function getMatchingContainersQuery()
    {
        $sizeId = $this->container_size_id ?? $this->id ?? null;
        $code = strtoupper(trim((string)$this->code));
        $sizeCat = trim((string)$this->size_category);

        return Container::with(['customer', 'detail.sizeRelation'])
            ->whereHas('detail', function ($q) use ($sizeId, $code, $sizeCat) {
                if ($sizeId) {
                    $q->where('container_size_id', $sizeId);
                } else {
                    $q->whereHas('sizeRelation', function ($sq) use ($code, $sizeCat) {
                        $sq->where('code', $code)
                           ->orWhere('size_category', $sizeCat);
                    });
                }
            });
    }

    /**
     * Get real-time stats from database container table
     */
    public function getDbStatsAttribute()
    {
        try {
            $baseQuery = $this->getMatchingContainersQuery();
            $total = (clone $baseQuery)->count();
            
            if ($total === 0) {
                return [
                    'total' => 0,
                    'empty' => 0,
                    'full' => 0,
                    'out' => 0,
                    'available' => 0,
                    'active_in_yard' => 0,
                    'total_teus' => 0,
                ];
            }

            $empty = (clone $baseQuery)->whereIn('condition', ['available', 'stripping'])->where('cy', 'active')->count();
            $full = (clone $baseQuery)->where('condition', 'stuffing')->count();
            $out = (clone $baseQuery)->where(function($q) {
                $q->where('condition', 'depot out')
                  ->orWhere('cy', 'inactive');
            })->count();

            $activeInYard = (clone $baseQuery)->where(function($q) {
                $q->where('cy', 'active')
                  ->orWhereNull('cy');
            })->where(function($q) {
                $q->whereNull('condition')
                  ->orWhere('condition', '!=', 'depot out');
            })->count();

            $available = (clone $baseQuery)->where('condition', 'available')->where('cy', 'active')->count();

            return [
                'total' => $total,
                'empty' => $empty,
                'full' => $full,
                'out' => $out,
                'available' => $available,
                'active_in_yard' => $activeInYard,
                'total_teus' => round($total * (float)$this->teus, 2),
            ];
        } catch (\Throwable $e) {
            return [
                'total' => 0,
                'empty' => 0,
                'full' => 0,
                'out' => 0,
                'available' => 0,
                'active_in_yard' => 0,
                'total_teus' => 0,
            ];
        }
    }
}
