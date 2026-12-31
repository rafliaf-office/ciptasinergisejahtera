<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Str;

class ContainerLolo extends Model
{
    protected $table = 'container_lolo';
    protected $primaryKey = 'lolo_id';
    protected $appends = ['id', 'receiving_id', 'delivery_id', 'tanggal', 'container_id'];

    protected ?int $pendingContainerId = null;
    protected bool $hasPendingContainerId = false;

    protected $fillable = [
        'lolo_id',
        'lolo_code',
        'customer_id',
        'container_id',
        'tanggal_shift',
        'tanggal',
        'shift',
        'seal',
        'status',
        'condition',
        'tonase',
        'ro_number',
        'vessel',
        'pol',
        'pod',
        'jam_in_out',
        'do_number',
        'nomor_polisi',
        'user_id',
        'staff',
        'movement_type',
        'note',
        'keterangan',
        'status_activity',
        'harga_lolo',
        'tanggal_tagihan',
        'bulan_tagihan',
        'is_duplicate',
        'duplicate_tag',
        'cycle_count',
        'container_lolo_slug',
    ];

    protected $casts = [
        'tanggal_shift' => 'datetime',
        'tanggal_tagihan' => 'datetime',
        'bulan_tagihan' => 'datetime',
        'is_duplicate' => 'boolean',
        'cycle_count' => 'integer',
    ];

    public static function resolveCondition(?string $condition, ?string $status = null, ?string $movementType = null): string
    {
        $condLower = strtolower(trim((string)$condition));
        if (in_array($condLower, ['stuffing', 'stripping', 'available', 'depot out'], true)) {
            return $condLower;
        }

        $moveUpper = strtoupper(trim((string)$movementType));
        if (str_contains($moveUpper, 'DEL') || str_contains($moveUpper, 'REL') || str_contains($moveUpper, 'OUT')) {
            return 'depot out';
        }
        if (str_contains($moveUpper, 'REC') || str_contains($moveUpper, 'RCV') || str_contains($moveUpper, 'IN')) {
            return 'available';
        }

        $statusLower = strtolower(trim((string)$status));
        if (str_contains($statusLower, 'stuff') || str_contains($statusLower, 'full') || str_contains($statusLower, 'load') || str_contains($statusLower, 'muat')) {
            return 'stuffing';
        }
        if (str_contains($statusLower, 'strip')) {
            return 'stripping';
        }

        return 'available';
    }

    public static function generateLoloSlug(?string $containerNumber, ?string $movementType = 'Receiving', $tanggalShift = null, ?int $cycleCount = 1): string
    {
        $cNum = trim((string)($containerNumber ?: 'container'));
        $move = strtolower(trim((string)($movementType ?: 'receiving')));
        $datePart = '';
        if ($tanggalShift instanceof \DateTimeInterface) {
            $datePart = $tanggalShift->format('Ymd');
        } elseif (!empty($tanggalShift) && preg_match('/^(\d{4})-(\d{2})-(\d{2})/', (string)$tanggalShift, $m)) {
            $datePart = $m[1] . $m[2] . $m[3];
        } else {
            $datePart = date('Ymd');
        }
        return Str::slug("{$cNum}-{$move}-{$datePart}-c" . ((int)($cycleCount ?: 1)));
    }

    protected static function booted()
    {
        static::saving(function ($model) {
            if (array_key_exists('container_id', $model->attributes)) {
                $rawCid = $model->attributes['container_id'];
                $model->pendingContainerId = ($rawCid !== null && $rawCid !== '' && (int) $rawCid > 0) ? (int) $rawCid : null;
                $model->hasPendingContainerId = true;
                unset($model->attributes['container_id']);
            }

            unset(
                $model->attributes['tanggal'],
                $model->attributes['container_number'],
                $model->attributes['customer_name'],
                $model->attributes['size'],
                $model->attributes['teus'],
                $model->attributes['time_stamp'],
                $model->attributes['grade']
            );

            if (!empty($model->attributes['jam_in_out']) && preg_match('/(\d{1,2}):(\d{2})(?::(\d{2}))?/', (string)$model->attributes['jam_in_out'], $jm)) {
                $model->attributes['jam_in_out'] = sprintf('%02d:%02d:%02d', (int)$jm[1], (int)$jm[2], (int)($jm[3] ?? 0));
            }

            if (empty($model->attributes['condition'])) {
                $model->attributes['condition'] = static::resolveCondition(
                    null,
                    $model->attributes['status'] ?? null,
                    $model->attributes['movement_type'] ?? 'Receiving'
                );
            }

            if (empty($model->attributes['container_lolo_slug'])) {
                $resolvedCid = $model->hasPendingContainerId ? $model->pendingContainerId : $model->loloDetail?->container_id;
                $cNum = $model->container?->container_number
                    ?? ($resolvedCid ? Container::where('container_id', $resolvedCid)->value('container_number') : null);
                if (!empty($cNum)) {
                    $model->attributes['container_lolo_slug'] = static::generateLoloSlug(
                        $cNum,
                        $model->attributes['movement_type'] ?? 'Receiving',
                        $model->attributes['tanggal_shift'] ?? null,
                        (int)($model->attributes['cycle_count'] ?? 1)
                    );
                }
            }
        });

        static::saved(function ($model) {
            if ($model->hasPendingContainerId && $model->lolo_id) {
                if ($model->pendingContainerId) {
                    $detail = ContainerLoloDetail::updateOrCreate(
                        ['lolo_id' => $model->lolo_id],
                        ['container_id' => $model->pendingContainerId]
                    );
                    $model->setRelation('loloDetail', $detail);
                } else {
                    ContainerLoloDetail::where('lolo_id', $model->lolo_id)->delete();
                    $model->unsetRelation('loloDetail');
                }
                $model->hasPendingContainerId = false;
            }
        });

        static::deleting(function ($model) {
            if ($model->lolo_id) {
                ContainerLoloDetail::where('lolo_id', $model->lolo_id)->delete();
            }
        });
    }

    public function getContainerNumberAttribute()
    {
        return $this->attributes['container_number'] ?? ($this->container?->container_number ?? null);
    }

    public function getCustomerNameAttribute()
    {
        return $this->attributes['customer_name'] ?? ($this->customer?->name ?? null);
    }

    public function getSizeAttribute()
    {
        return $this->attributes['size'] ?? ($this->container?->detail?->sizeRelation?->code ?? ($this->container?->size ?? null));
    }

    public function getTeusAttribute()
    {
        return $this->attributes['teus'] ?? ($this->container?->detail?->sizeRelation?->teus ?? null);
    }

    public function getGradeAttribute()
    {
        return $this->attributes['grade']
            ?? ($this->container?->detail?->gradeRelation?->container_grade_name
            ?? ($this->container?->detail?->gradeRelation?->name ?? null));
    }

    public function getTanggalAttribute()
    {
        return $this->attributes['tanggal_shift'] ?? ($this->attributes['tanggal'] ?? null);
    }

    public function setTanggalAttribute($value)
    {
        $this->attributes['tanggal_shift'] = $value;
    }

    public function getIdAttribute()
    {
        return $this->attributes['lolo_id'] ?? ($this->attributes['receiving_id'] ?? null);
    }

    public function getReceivingIdAttribute()
    {
        return $this->attributes['lolo_id'] ?? ($this->attributes['receiving_id'] ?? null);
    }

    public function setReceivingIdAttribute($value)
    {
        $this->attributes['lolo_id'] = $value;
    }

    public function getDeliveryIdAttribute()
    {
        return $this->attributes['lolo_id'] ?? ($this->attributes['receiving_id'] ?? null);
    }

    public function setDeliveryIdAttribute($value)
    {
        $this->attributes['lolo_id'] = $value;
    }

    public function getContainerIdAttribute()
    {
        if ($this->hasPendingContainerId) {
            return $this->pendingContainerId;
        }
        return $this->attributes['container_id'] ?? ($this->loloDetail?->container_id ?? null);
    }

    public function setContainerIdAttribute($value): void
    {
        $this->pendingContainerId = ($value !== null && $value !== '' && (int) $value > 0) ? (int) $value : null;
        $this->hasPendingContainerId = true;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function loloDetail(): HasOne
    {
        return $this->hasOne(ContainerLoloDetail::class, 'lolo_id', 'lolo_id');
    }

    public function loloDetails(): HasMany
    {
        return $this->hasMany(ContainerLoloDetail::class, 'lolo_id', 'lolo_id');
    }

    public function container(): HasOneThrough
    {
        return $this->hasOneThrough(
            Container::class,
            ContainerLoloDetail::class,
            'lolo_id',
            'container_id',
            'lolo_id',
            'container_id'
        );
    }

    public function scopeForContainer($query, int $containerId)
    {
        return $query->whereHas('loloDetail', fn ($q) => $q->where('container_id', $containerId));
    }

    public function damages()
    {
        return $this->hasMany(ContainerDamage::class, 'container_lolo_id', 'lolo_id');
    }

    public function scopeReceiving($query)
    {
        return $query->where(function ($q) {
            $q->where('movement_type', 'Receiving')
              ->orWhereNull('movement_type');
        });
    }

    public function scopeDelivery($query)
    {
        return $query->where('movement_type', 'Delivery');
    }
}
