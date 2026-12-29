<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Container extends Model
{
    protected $table = 'container';
    protected $primaryKey = 'container_id';

    public const VALID_CONDITIONS = [
        'stuffing',
        'stripping',
        'available',
        'depot out',
    ];

    protected $fillable = [
        'container_slug',
        'container_number',
        'size',
        'condition',
        'cy',
        'customer_id',
    ];

    /**
     * Buffer untuk menyimpan container_category_id dan container_grade_id
     * yang telah dipindahkan ke tabel container_detail.
     */
    public array $pendingCategoryGrade = [];

    public static function normalizeCondition(?string $condition, ?string $status = null, ?string $cy = null): string
    {
        $condLower = strtolower(trim((string)$condition));
        $statusLower = strtolower(trim((string)$status));
        $cyLower = strtolower(trim((string)$cy));

        if ($condLower === 'depot out' || $cyLower === 'inactive' || in_array($condLower, ['out', 'gate out', 'tidak aktif', 'inactive'], true) || in_array($statusLower, ['out', 'depot out', 'gate out', 'tidak aktif', 'inactive'], true)) {
            return 'depot out';
        }

        if ($condLower === 'stuffing' || str_contains($condLower, 'stuff') || str_contains($condLower, 'full') || str_contains($condLower, 'load') || str_contains($condLower, 'muat')) {
            return 'stuffing';
        }

        if ($condLower === 'stripping' || str_contains($condLower, 'strip')) {
            return 'stripping';
        }

        if (str_contains($statusLower, 'stuff') || str_contains($statusLower, 'full') || str_contains($statusLower, 'load') || str_contains($statusLower, 'muat')) {
            return 'stuffing';
        }

        if (str_contains($statusLower, 'strip')) {
            return 'stripping';
        }

        if (in_array($condLower, self::VALID_CONDITIONS, true)) {
            return $condLower;
        }

        return 'available';
    }

    public function getHashIdAttribute(): string
    {
        return \App\Services\IdEncryptionHelper::encrypt($this->container_id ?? $this->id);
    }

    public function getEncryptedIdAttribute(): string
    {
        return \App\Services\IdEncryptionHelper::encrypt($this->container_id ?? $this->id);
    }

    public static function generateSlug(?string $containerNumber): ?string
    {
        $clean = trim((string)$containerNumber);
        if ($clean === '') {
            return null;
        }
        return Str::slug($clean);
    }

    public static function resolveCategoryId(?string $kepemilikan, ?string $ownership = null): ?int
    {
        $val = strtoupper(trim((string)($kepemilikan ?: $ownership)));
        if (empty($val) || $val === '-') {
            return ContainerCategory::where('container_category_code', 'PELANGGAN')->value('container_category_id') ?? 5;
        }

        if (is_numeric($val)) {
            $catId = (int)$val;
            if (ContainerCategory::where('container_category_id', $catId)->exists()) {
                return $catId;
            }
        }

        if (str_contains($val, 'ICON')) {
            return ContainerCategory::where('container_category_code', 'ICON')->value('container_category_id') ?? 4;
        }
        if (str_contains($val, 'BGR')) {
            return ContainerCategory::where('container_category_code', 'BGR')->value('container_category_id') ?? 6;
        }
        if (str_contains($val, 'FREE') || str_contains($val, 'RENT') || str_contains($val, 'SEWA')) {
            return ContainerCategory::where('container_category_code', 'FREE USE')->value('container_category_id')
                ?? (ContainerCategory::where('container_category_code', 'FREEUSE')->value('container_category_id') ?? 2);
        }
        if (str_contains($val, 'EXPORT') || str_contains($val, 'EKSPOR')) {
            return ContainerCategory::where('container_category_code', 'EXPORT')->value('container_category_id') ?? 3;
        }
        if (str_contains($val, 'LOCAL') || str_contains($val, 'LOKAL')) {
            return ContainerCategory::where('container_category_code', 'LOCAL')->value('container_category_id') ?? 1;
        }
        return ContainerCategory::where('container_category_code', 'PELANGGAN')->value('container_category_id')
            ?? (ContainerCategory::where('container_category_code', 'LOCAL')->value('container_category_id') ?? 5);
    }

    public static function resolveGradeId(?string $gradeName): ?int
    {
        $g = strtoupper(trim((string)$gradeName));
        if (empty($g) || $g === '-') {
            return ContainerGrade::where('container_grade_code', 'GRADE_A_BIASA')->value('container_grade_id') ?? 2;
        }

        if (is_numeric($g)) {
            $gradeId = (int)$g;
            if (ContainerGrade::where('container_grade_id', $gradeId)->exists()) {
                return $gradeId;
            }
        }

        // Direct match with container_grade_name or container_grade_code
        $direct = ContainerGrade::whereRaw('UPPER(container_grade_name) = ?', [$g])
            ->orWhereRaw('UPPER(container_grade_code) = ?', [$g])
            ->value('container_grade_id');
        if ($direct) {
            return (int)$direct;
        }

        if (str_contains($g, 'PREMIUM') || $g === 'A+' || str_contains($g, 'GRADE A+')) {
            return ContainerGrade::where('container_grade_code', 'GRADE_A_PREMIUM')->value('container_grade_id') ?? 1;
        }

        if ($g === 'B' || preg_match('/\bGRADE\s*B\b/', $g)) {
            return ContainerGrade::where('container_grade_code', 'GRADE_B')->value('container_grade_id') ?? 3;
        }

        if ($g === 'C' || preg_match('/\bGRADE\s*C\b/', $g)) {
            return ContainerGrade::where('container_grade_code', 'GRADE_C')->value('container_grade_id') ?? 4;
        }

        if (str_contains($g, 'B') && !str_contains($g, 'BIASA') && !str_contains($g, 'BGR') && !str_contains($g, 'BLOCK')) {
            return ContainerGrade::where('container_grade_code', 'GRADE_B')->value('container_grade_id') ?? 3;
        }

        return ContainerGrade::where('container_grade_code', 'GRADE_A_BIASA')->value('container_grade_id') ?? 2;
    }

    public static function resolveOwnershipId(?string $ownershipName, ?int $customerId = null): int
    {
        $val = strtoupper(trim((string)$ownershipName));
        if (empty($val) || $val === '-' || $val === '0') {
            return 0;
        }

        if (is_numeric($val)) {
            $id = (int)$val;
            if (ContainerOwnership::where('container_ownership_id', $id)->exists()) {
                return $id;
            }
        }

        $query = ContainerOwnership::query();
        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        $record = (clone $query)->where(function($q) use ($val) {
            $q->whereRaw('UPPER(ownership_name) = ?', [$val])
              ->orWhereRaw('UPPER(ownership_name_2) = ?', [$val]);
        })->first();

        if ($record) {
            return $record->container_ownership_id;
        }

        if (str_contains($val, 'RENT') || str_contains($val, 'SEWA')) {
            $rec = (clone $query)->where(function($q) {
                $q->where('ownership_name', 'LIKE', '%RENT%')
                  ->orWhere('ownership_name_2', 'LIKE', '%SEWA%');
            })->first();
            if ($rec) return $rec->container_ownership_id;
        }

        if (str_contains($val, 'CUSTOMER') || str_contains($val, 'PELANGGAN')) {
            $rec = (clone $query)->where(function($q) {
                $q->where('ownership_name', 'LIKE', '%CUSTOMER%')
                  ->orWhere('ownership_name_2', 'LIKE', '%Customer%');
            })->first();
            if ($rec) return $rec->container_ownership_id;
        }

        if (str_contains($val, 'ICON') || str_contains($val, 'SENDIRI')) {
            $rec = (clone $query)->where(function($q) {
                $q->where('ownership_name', 'LIKE', '%ICON%')
                  ->orWhere('ownership_name_2', 'LIKE', '%Sendiri%');
            })->first();
            if ($rec) return $rec->container_ownership_id;
        }

        if ($customerId) {
            return static::resolveOwnershipId($ownershipName, null);
        }

        return 0;
    }

    public static function resolveSizeId($rawSize): int
    {
        if (is_numeric($rawSize)) {
            $id = (int)$rawSize;
            if ($id >= 1 && $id <= 10) {
                return $id;
            }
        }
        if (empty($rawSize)) {
            return 1;
        }
        $str = strtoupper(trim((string)$rawSize));
        if (str_contains($str, '21')) {
            return 10; // 21_GP
        }
        if (str_contains($str, '45')) {
            return 4; // 45_HC
        }
        if (str_contains($str, '20')) {
            if (str_contains($str, 'RF') || str_contains($str, 'REEFER') || str_contains($str, 'PENDINGIN')) return 5;
            if (str_contains($str, 'OT') || str_contains($str, 'OPEN')) return 7;
            if (str_contains($str, 'FR') || str_contains($str, 'FLAT')) return 8;
            if (str_contains($str, 'TK') || str_contains($str, 'TANK')) return 9;
            return 1; // 20_GP
        }
        if (str_contains($str, '40')) {
            if (str_contains($str, 'RF') || str_contains($str, 'REEFER') || str_contains($str, 'PENDINGIN')) return 6;
            if (str_contains($str, 'HC') || str_contains($str, 'HIGH') || str_contains($str, 'HQ') || str_contains($str, 'CUBE')) return 2; // 40_HC
            if (str_contains($str, 'FR') || str_contains($str, 'FLAT')) return 8;
            return 3; // 40_GP
        }
        try {
            $match = ContainerSize::where('code', $str)->first();
            if ($match) {
                return $match->container_size_id;
            }
        } catch (\Throwable $e) {}
        return 1;
    }

    protected static function booted()
    {
        static::saving(function ($container) {
            // Kolom 'status' sudah digabung ke 'condition' pada tabel container
            $rawStatusAttr = $container->attributes['status'] ?? null;
            unset($container->attributes['status']);

            $container->attributes['condition'] = static::normalizeCondition(
                $container->attributes['condition'] ?? null,
                $rawStatusAttr,
                $container->attributes['cy'] ?? null
            );

            if (empty($container->attributes['container_slug']) && !empty($container->container_number)) {
                $container->attributes['container_slug'] = static::generateSlug($container->container_number);
            }

            // Tangkap dan keluarkan container_category_id & container_grade_id dari kolom container
            // karena header tersebut sudah dipindah secara resmi ke tabel container_detail
            if (array_key_exists('container_category_id', $container->attributes)) {
                $container->pendingCategoryGrade['container_category_id'] = $container->attributes['container_category_id'];
                unset($container->attributes['container_category_id']);
            }
            if (array_key_exists('container_grade_id', $container->attributes)) {
                $container->pendingCategoryGrade['container_grade_id'] = $container->attributes['container_grade_id'];
                unset($container->attributes['container_grade_id']);
            }
            if (array_key_exists('container_ownership_id', $container->attributes)) {
                $container->pendingCategoryGrade['container_ownership_id'] = $container->attributes['container_ownership_id'];
                unset($container->attributes['container_ownership_id']);
            }
            if (array_key_exists('container_size_id', $container->attributes)) {
                $container->pendingCategoryGrade['container_size_id'] = static::resolveSizeId($container->attributes['container_size_id']);
                unset($container->attributes['container_size_id']);
            }
            if (array_key_exists('size', $container->attributes) && empty($container->pendingCategoryGrade['container_size_id'])) {
                $container->pendingCategoryGrade['container_size_id'] = static::resolveSizeId($container->attributes['size']);
            }
            unset($container->attributes['size']);

            // Tangkap dan keluarkan 'kepemilikan' dari kolom tabel container
            // karena kepemilikan kini merujuk pada container_category_id di tabel container_detail
            if (array_key_exists('kepemilikan', $container->attributes)) {
                $rawKep = $container->attributes['kepemilikan'];
                unset($container->attributes['kepemilikan']);
                if (empty($container->pendingCategoryGrade['container_category_id'])) {
                    $catId = static::resolveCategoryId($rawKep, $container->attributes['ownership'] ?? null);
                    if ($catId) {
                        $container->pendingCategoryGrade['container_category_id'] = $catId;
                    }
                }
            }

            // Tangkap dan keluarkan 'ownership' dari kolom tabel container
            // karena tabel container tidak lagi memiliki kolom ownership (sudah dipindah ke customer_id & container_detail)
            if (array_key_exists('ownership', $container->attributes)) {
                $rawOwn = $container->attributes['ownership'];
                unset($container->attributes['ownership']);
                if (empty($container->attributes['customer_id']) && !empty($rawOwn)) {
                    $foundCust = Customer::where('short_name', $rawOwn)
                        ->orWhere('name', $rawOwn)
                        ->orWhere('customer_code', $rawOwn)
                        ->first();
                    if ($foundCust) {
                        $container->attributes['customer_id'] = $foundCust->customer_id;
                    }
                }
                if (empty($container->pendingCategoryGrade['container_ownership_id']) && !empty($rawOwn) && $rawOwn !== '-') {
                    $ownId = static::resolveOwnershipId($rawOwn, $container->attributes['customer_id'] ?? null);
                    if ($ownId) {
                        $container->pendingCategoryGrade['container_ownership_id'] = $ownId;
                    }
                }
            }

            // Pastikan customer_id terisi saat insert/save: jika belum ada, cari default customer
            if (empty($container->attributes['customer_id'])) {
                $defaultCust = Customer::first();
                if ($defaultCust) {
                    $container->attributes['customer_id'] = $defaultCust->customer_id;
                }
            }

            // Bersihkan semua atribut non-tabel container
            unset(
                $container->attributes['ownership'],
                $container->attributes['kepemilikan'],
                $container->attributes['container_category_id'],
                $container->attributes['container_grade_id'],
                $container->attributes['container_ownership_id'],
                $container->attributes['container_size_id'],
                $container->attributes['status'],
                $container->attributes['grade'],
                $container->attributes['yard'],
                $container->attributes['depot'],
                $container->attributes['block'],
                $container->attributes['blok'],
                $container->attributes['row'],
                $container->attributes['slot'],
                $container->attributes['tier'],
                $container->attributes['note'],
                $container->attributes['deskripsi'],
                $container->attributes['size']
            );
        });

        static::saved(function ($container) {
            if (!empty($container->pendingCategoryGrade) && $container->container_id) {
                $catId = $container->pendingCategoryGrade['container_category_id'] ?? null;
                $gradeId = $container->pendingCategoryGrade['container_grade_id'] ?? null;
                $ownId = $container->pendingCategoryGrade['container_ownership_id'] ?? null;
                $sizeId = $container->pendingCategoryGrade['container_size_id'] ?? null;
                
                $detailUpdates = [];
                if (!is_null($catId)) $detailUpdates['container_category_id'] = $catId;
                if (!is_null($gradeId)) $detailUpdates['container_grade_id'] = $gradeId;
                if (!is_null($ownId)) $detailUpdates['container_ownership_id'] = $ownId;
                if (!is_null($sizeId)) $detailUpdates['container_size_id'] = $sizeId;

                if (!empty($detailUpdates)) {
                    ContainerDetail::updateOrCreate(
                        ['container_id' => $container->container_id],
                        $detailUpdates
                    );
                }
            }
        });
    }

    public function getSizeAttribute($value = null): string
    {
        if ($this->relationLoaded('detail') && $this->detail) {
            if ($this->detail->relationLoaded('sizeRelation') && $this->detail->sizeRelation) {
                return $this->detail->sizeRelation->code ?? ($this->detail->sizeRelation->name ?? '20_GP');
            }
            if (!empty($this->detail->container_size_id)) {
                return $this->detail->sizeRelation?->code ?? '20_GP';
            }
        }
        if ($this->relationLoaded('sizeRelation') && $this->sizeRelation) {
            return $this->sizeRelation->code ?? ($this->sizeRelation->name ?? '20_GP');
        }
        if (!empty($this->container_id)) {
            $size = $this->sizeRelation()->first();
            if ($size) {
                return $size->code ?? ($size->name ?? '20_GP');
            }
        }
        return $value ?: '20_GP';
    }

    public function getOwnershipAttribute($value = null): string
    {
        if ($this->relationLoaded('customer') && $this->customer) {
            return $this->customer->short_name ?: ($this->customer->name ?: ($value ?: '-'));
        }
        if (!empty($this->attributes['customer_id'])) {
            $cust = Customer::find($this->attributes['customer_id']);
            if ($cust) {
                return $cust->short_name ?: ($cust->name ?: ($value ?: '-'));
            }
        }
        return $value ?: '-';
    }

    public function setOwnershipAttribute($value): void
    {
        unset($this->attributes['ownership']);
        if (empty($this->attributes['customer_id']) && !empty($value)) {
            $foundCust = Customer::where('short_name', $value)
                ->orWhere('name', $value)
                ->orWhere('customer_code', $value)
                ->first();
            if ($foundCust) {
                $this->attributes['customer_id'] = $foundCust->customer_id;
            }
        }
        if (!empty($value) && $value !== '-') {
            $ownId = static::resolveOwnershipId($value, $this->attributes['customer_id'] ?? null);
            if ($ownId) {
                $this->pendingCategoryGrade['container_ownership_id'] = $ownId;
            }
        }
    }

    public function getStatusAttribute(): string
    {
        $cond = strtolower(trim((string)($this->attributes['condition'] ?? 'available')));
        $cy = strtolower(trim((string)($this->attributes['cy'] ?? 'active')));

        if ($cond === 'depot out' || $cy === 'inactive') {
            return 'Depot Out';
        }
        return match ($cond) {
            'stuffing' => 'Full / Loaded',
            'stripping' => 'Empty',
            default => 'Available',
        };
    }

    public function setStatusAttribute($value): void
    {
        $currentCond = $this->attributes['condition'] ?? null;
        $this->attributes['condition'] = static::normalizeCondition(
            $currentCond,
            is_string($value) ? $value : null,
            $this->attributes['cy'] ?? null
        );
    }

    public function setConditionAttribute($value): void
    {
        $this->attributes['condition'] = static::normalizeCondition(
            is_string($value) ? $value : null,
            null,
            $this->attributes['cy'] ?? null
        );
    }

    public function getContainerCategoryIdAttribute()
    {
        return $this->pendingCategoryGrade['container_category_id'] 
            ?? ($this->detail?->container_category_id ?? null);
    }

    public function setContainerCategoryIdAttribute($value): void
    {
        $this->pendingCategoryGrade['container_category_id'] = $value;
        unset($this->attributes['container_category_id']);

        if ($this->exists && !empty($this->container_id)) {
            ContainerDetail::updateOrCreate(
                ['container_id' => $this->container_id],
                ['container_category_id' => $value]
            );
            if ($this->relationLoaded('detail') && $this->detail) {
                $this->detail->container_category_id = $value;
            }
        }
    }

    public function getContainerGradeIdAttribute()
    {
        return $this->pendingCategoryGrade['container_grade_id'] 
            ?? ($this->detail?->container_grade_id ?? null);
    }

    public function setContainerGradeIdAttribute($value): void
    {
        $this->pendingCategoryGrade['container_grade_id'] = $value;
        unset($this->attributes['container_grade_id']);

        if ($this->exists && !empty($this->container_id)) {
            ContainerDetail::updateOrCreate(
                ['container_id' => $this->container_id],
                ['container_grade_id' => $value]
            );
            if ($this->relationLoaded('detail') && $this->detail) {
                $this->detail->container_grade_id = $value;
            }
        }
    }

    public function getContainerOwnershipIdAttribute()
    {
        return $this->pendingCategoryGrade['container_ownership_id'] 
            ?? ($this->detail?->container_ownership_id ?? null);
    }

    public function getContainerSizeIdAttribute()
    {
        return $this->pendingCategoryGrade['container_size_id'] 
            ?? ($this->detail?->container_size_id ?? static::resolveSizeId($this->attributes['size'] ?? null));
    }

    public function setContainerSizeIdAttribute($value): void
    {
        $resolved = static::resolveSizeId($value);
        $this->pendingCategoryGrade['container_size_id'] = $resolved;
        unset($this->attributes['container_size_id']);

        if ($this->exists && !empty($this->container_id)) {
            ContainerDetail::updateOrCreate(
                ['container_id' => $this->container_id],
                ['container_size_id' => $resolved]
            );
            if ($this->relationLoaded('detail') && $this->detail) {
                $this->detail->container_size_id = $resolved;
            }
        }
    }

    public function sizeRelation()
    {
        return $this->hasOneThrough(
            ContainerSize::class,
            ContainerDetail::class,
            'container_id',
            'container_size_id',
            'container_id',
            'container_size_id'
        );
    }

    public function blockDetail(): HasOne
    {
        return $this->hasOne(ContainerBlockDetail::class, 'container_id', 'container_id');
    }

    public function setContainerOwnershipIdAttribute($value): void
    {
        $this->pendingCategoryGrade['container_ownership_id'] = $value;
        unset($this->attributes['container_ownership_id']);

        if ($this->exists && !empty($this->container_id)) {
            ContainerDetail::updateOrCreate(
                ['container_id' => $this->container_id],
                ['container_ownership_id' => $value]
            );
            if ($this->relationLoaded('detail') && $this->detail) {
                $this->detail->container_ownership_id = $value;
            }
        }
    }

    public function getCategoryContainerIdAttribute()
    {
        return $this->container_category_id;
    }

    public function setCategoryContainerIdAttribute($value): void
    {
        $this->setContainerCategoryIdAttribute($value);
    }

    public function getKepemilikanAttribute(): string
    {
        return $this->category?->name 
            ?? $this->detail?->category?->name 
            ?? (ContainerCategory::find($this->container_category_id)?->name ?? 'ICON');
    }

    public function setKepemilikanAttribute($value): void
    {
        unset($this->attributes['kepemilikan']);
        $catId = static::resolveCategoryId($value, $this->attributes['ownership'] ?? null);
        if ($catId) {
            $this->setContainerCategoryIdAttribute($catId);
        }
    }

    public function category()
    {
        return $this->hasOneThrough(
            ContainerCategory::class,
            ContainerDetail::class,
            'container_id',
            'container_category_id',
            'container_id',
            'container_category_id'
        );
    }

    public function grade()
    {
        return $this->hasOneThrough(
            ContainerGrade::class,
            ContainerDetail::class,
            'container_id',
            'container_grade_id',
            'container_id',
            'container_grade_id'
        );
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function detail(): HasOne
    {
        return $this->hasOne(ContainerDetail::class, 'container_id', 'container_id');
    }

    public function containerOwnership()
    {
        return $this->hasOneThrough(
            ContainerOwnership::class,
            ContainerDetail::class,
            'container_id',
            'container_ownership_id',
            'container_id',
            'container_ownership_id'
        );
    }

    public function ownershipRecord()
    {
        return $this->hasOneThrough(
            ContainerOwnership::class,
            ContainerDetail::class,
            'container_id',
            'container_ownership_id',
            'container_id',
            'container_ownership_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id', 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'container_id', 'container_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ContainerLog::class, 'container_id', 'container_id');
    }

    public function trackings(): HasMany
    {
        return $this->hasMany(ContainerTracking::class, 'container_id', 'container_id');
    }

    public function latestTracking(): HasOne
    {
        return $this->hasOne(ContainerTracking::class, 'container_id', 'container_id')->latestOfMany('tracked_at');
    }

    public function lolo(): HasManyThrough
    {
        return $this->hasManyThrough(
            ContainerLolo::class,
            ContainerLoloDetail::class,
            'container_id',
            'lolo_id',
            'container_id',
            'lolo_id'
        );
    }

    public function receivings(): HasManyThrough
    {
        return $this->hasManyThrough(
            ContainerReceiving::class,
            ContainerLoloDetail::class,
            'container_id',
            'lolo_id',
            'container_id',
            'lolo_id'
        );
    }
}
