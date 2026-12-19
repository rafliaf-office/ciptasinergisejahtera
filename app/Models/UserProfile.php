<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'user_profile';
    protected $primaryKey = 'user_profile_id';

    protected $fillable = [
        'user_id',
        'user_level_id',
        'avatar',
        'phone',
        'job_title',
        'department',
        'address',
        'bio',
        'gender',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::saved(function (UserProfile $profile) {
            $changes = $profile->wasRecentlyCreated ? $profile->getAttributes() : $profile->getChanges();
            unset($changes['id'], $changes['user_profile_id'], $changes['user_id'], $changes['created_at'], $changes['updated_at']);
            if (empty($changes)) {
                return;
            }

            $actor = Auth::user();
            $actorNote = $actor ? " oleh {$actor->name} (user_id: {$actor->user_id})" : '';
            $parts = [];
            foreach ($changes as $field => $newVal) {
                if ($field === 'avatar') {
                    $parts[] = $newVal ? 'foto profil diperbarui' : 'foto profil dihapus';
                } else {
                    $oldVal = $profile->wasRecentlyCreated ? '-' : ($profile->getOriginal($field) ?? '-');
                    $parts[] = "{$field}: {$oldVal} -> " . ($newVal ?? '-');
                }
            }

            UserLog::record(
                $profile->user_id,
                'profile_update',
                "Perubahan profil user_id #{$profile->user_id}{$actorNote}: " . implode('; ', $parts)
            );
        });
    }

    /**
     * Relasi ke model User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Relasi ke model UserLevel (user_level_id)
     */
    public function userLevel(): BelongsTo
    {
        return $this->belongsTo(UserLevel::class, 'user_level_id', 'user_level_id');
    }

    /**
     * Accessor URL Avatar dengan Fallback Otomatis
     */
    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->avatar)) {
            $avatar = trim((string) $this->avatar);
            if (str_starts_with($avatar, 'http://') || str_starts_with($avatar, 'https://')) {
                return $avatar;
            }

            $cleanPath = ltrim($avatar, '/');
            if (str_starts_with($cleanPath, 'storage/')) {
                return '/' . $cleanPath;
            }

            if (file_exists(public_path($cleanPath)) && !str_starts_with($cleanPath, 'avatars/')) {
                return '/' . $cleanPath;
            }

            return '/storage/' . $cleanPath;
        }

        $name = $this->user->name ?? 'User';
        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=6366f1&color=ffffff&bold=true&size=256';
    }
}
