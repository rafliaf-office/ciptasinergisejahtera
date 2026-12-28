<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityNotification extends Model
{
    protected $table = 'activity_notifications';

    protected $fillable = [
        'actor_id',
        'actor_name',
        'actor_email',
        'actor_role',
        'action',
        'module',
        'title',
        'description',
        'subject_type',
        'subject_id',
        'subject_label',
        'http_method',
        'route_name',
        'url',
        'target_url',
        'changes',
        'affected_count',
        'ip_address',
        'is_read',
        'read_at',
        'read_by',
    ];

    protected $casts = [
        'changes' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'affected_count' => 'integer',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id', 'user_id');
    }

    public function toArrayForFrontend(): array
    {
        $tz = config('app.timezone', 'Asia/Jakarta');
        $created = $this->created_at ? $this->created_at->copy()->timezone($tz) : null;
        $readAt = $this->read_at ? $this->read_at->copy()->timezone($tz) : null;

        return [
            'id' => (int) $this->id,
            'actor_id' => $this->actor_id ? (int) $this->actor_id : null,
            'actor_name' => (string) ($this->actor_name ?: 'System'),
            'actor_email' => (string) ($this->actor_email ?: ''),
            'actor_role' => (string) ($this->actor_role ?: 'User'),
            'action' => (string) ($this->action ?: 'other'),
            'module' => (string) ($this->module ?: 'Sistem'),
            'title' => (string) ($this->title ?: ''),
            'description' => (string) ($this->description ?: ''),
            'subject_type' => (string) ($this->subject_type ?: ''),
            'subject_id' => (string) ($this->subject_id ?: ''),
            'subject_label' => (string) ($this->subject_label ?: ''),
            'http_method' => (string) ($this->http_method ?: ''),
            'route_name' => (string) ($this->route_name ?: ''),
            'url' => (string) ($this->url ?: ''),
            'target_url' => (string) ($this->target_url ?: ''),
            'changes' => is_array($this->changes) ? $this->changes : [],
            'affected_count' => (int) ($this->affected_count ?: 1),
            'ip_address' => (string) ($this->ip_address ?: ''),
            'is_read' => (bool) $this->is_read,
            'read_at_display' => $readAt ? $readAt->format('d/m/Y H:i:s') . ' WIB' : null,
            'created_at_display' => $created ? $created->format('d/m/Y H:i:s') . ' WIB' : '-',
            'created_date' => $created ? $created->format('Y-m-d') : '',
            'relative_time' => $created ? $created->diffForHumans() : '-',
        ];
    }
}
