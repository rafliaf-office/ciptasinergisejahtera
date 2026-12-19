<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerLog extends Model
{
    protected $table = 'container_logs';
    protected $primaryKey = 'container_log_id';

    protected $fillable = [
        'container_log_id',
        'container_id',
        'container_number',
        'prefix',
        'tanggal',
        'status',
        'user',
        'catatan',
        'depot',
        'vendor',
        'voyage',
        'no_release',
        'activity_type',
        'extra_data',
        // Aliases for backwards compatibility with legacy calls
        'lokasi',
        'keterangan',
        'petugas',
        'notes',
        'note',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'extra_data' => 'array',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            // Auto extract prefix if empty
            if (empty($model->prefix) && !empty($model->container_number)) {
                $clean = preg_replace('/[^A-Za-z0-9]/', '', (string)$model->container_number);
                $model->prefix = strtoupper(substr($clean, 0, 4));
            }

            // Fallback user if empty
            if (empty($model->user)) {
                $model->user = auth()->user()?->name ?? 'Cipta Sinergi Sejahtera (CSS)';
            }

            // Fallback tanggal if empty
            if (empty($model->tanggal)) {
                $model->tanggal = now();
            }

            // Fallback status if empty
            if (empty($model->status)) {
                $model->status = 'Aktivitas Kontainer';
            }
        });
    }

    // Mutator Aliases
    public function setLokasiAttribute($value)
    {
        $this->attributes['depot'] = $value;
    }

    public function setKeteranganAttribute($value)
    {
        $this->attributes['catatan'] = $value;
    }

    public function setPetugasAttribute($value)
    {
        $this->attributes['user'] = $value;
    }

    public function setNotesAttribute($value)
    {
        $this->attributes['catatan'] = $value;
    }

    public function setNoteAttribute($value)
    {
        $this->attributes['catatan'] = $value;
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'container_id', 'container_id');
    }

    /**
     * Scope query by container prefix (e.g. 'SEGU', 'ICCU')
     */
    public function scopePrefix($query, string $prefix)
    {
        return $query->where('prefix', strtoupper(trim($prefix)));
    }

    /**
     * Scope query by container number
     */
    public function scopeContainerNumber($query, string $number)
    {
        return $query->where('container_number', strtoupper(trim($number)));
    }
}
