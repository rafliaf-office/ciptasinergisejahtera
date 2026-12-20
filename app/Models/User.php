<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'status',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user) {
            $actor = Auth::user();
            $actorNote = $actor ? " oleh {$actor->name} (user_id: {$actor->user_id})" : '';
            UserLog::record(
                $user->user_id,
                'user_created',
                "Akun user dibuat{$actorNote}: {$user->name} ({$user->email}), status: {$user->status}."
            );
        });

        static::updated(function (User $user) {
            $changes = $user->getChanges();
            unset($changes['updated_at'], $changes['remember_token']);
            if (empty($changes)) {
                return;
            }

            $actor = Auth::user();
            $actorNote = $actor ? " oleh {$actor->name} (user_id: {$actor->user_id})" : '';

            $parts = [];
            $logType = 'user_update';

            if (array_key_exists('password', $changes)) {
                $parts[] = 'password diperbarui';
                $logType = 'password_update';
            }

            if (array_key_exists('status', $changes)) {
                $oldStatus = $user->getOriginal('status') ?? '-';
                $parts[] = "status: {$oldStatus} -> {$changes['status']}";
                if ($logType === 'user_update') {
                    $logType = 'status_update';
                }
            }

            foreach (['name', 'email', 'email_verified_at'] as $field) {
                if (array_key_exists($field, $changes)) {
                    $oldVal = $user->getOriginal($field) ?? '-';
                    $newVal = $changes[$field] ?? '-';
                    $parts[] = "{$field}: {$oldVal} -> {$newVal}";
                }
            }

            if (empty($parts)) {
                $parts[] = 'kolom diubah: ' . implode(', ', array_keys($changes));
            }

            UserLog::record(
                $user->user_id,
                $logType,
                "Perubahan akun user_id #{$user->user_id}{$actorNote}: " . implode('; ', $parts)
            );
        });
    }

    public function logs(): HasMany
    {
        return $this->hasMany(UserLog::class, 'user_id', 'user_id');
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class, 'user_id', 'user_id');
    }

    public function userWashing(): HasOne
    {
        return $this->hasOne(UserWashing::class, 'user_id', 'user_id');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'user_id');
    }

    /**
     * Accessor untuk mempermudah pemanggilan foto profil ($user->avatar_url)
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->profile && !empty($this->profile->avatar_url)) {
            return $this->profile->avatar_url;
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name ?? 'User') . '&background=6366f1&color=ffffff&bold=true&size=256';
    }
}
