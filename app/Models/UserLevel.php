<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserLevel extends Model
{
    use HasFactory;

    protected $table = 'user_level';
    protected $primaryKey = 'user_level_id';

    protected $fillable = [
        'user_level_slug',
        'user_level_name',
        'user_level_code',
        'page',
    ];

    protected static function booted(): void
    {
        static::saved(function (UserLevel $level) {
            try {
                $level->syncSpatieRole();
            } catch (\Throwable $e) {
                // Ignore if roles table is unavailable during early migrations
            }
        });
    }

    public function resolveSpatieRoleName(): string
    {
        $slug = strtolower(trim((string) $this->user_level_slug));
        if ($slug === '') {
            $slug = Str::slug((string) $this->user_level_name);
        }
        if ($slug === '' || $slug === 'superadmin') {
            return $slug === 'superadmin' ? 'super-admin' : 'admin';
        }
        return $slug;
    }

    public function resolveRouteGroupRole(): ?string
    {
        $page = strtolower(trim((string) $this->page));
        if ($page === '') {
            return null;
        }
        if (str_starts_with($page, '/super')) {
            return 'super-admin';
        }
        if (str_starts_with($page, '/gate')) {
            return 'gate';
        }
        if (str_starts_with($page, '/tally')) {
            return 'tally';
        }
        if (str_starts_with($page, '/manager')) {
            return 'manager';
        }
        if (str_starts_with($page, '/customer')) {
            return 'customer';
        }
        if (str_starts_with($page, '/admin')) {
            return 'admin';
        }
        return null;
    }

    public function syncSpatieRole(): Role
    {
        $roleName = $this->resolveSpatieRoleName();
        return Role::firstOrCreate([
            'name' => $roleName,
            'guard_name' => 'web',
        ]);
    }

    public function profiles(): HasMany
    {
        return $this->hasMany(UserProfile::class, 'user_level_id', 'user_level_id');
    }
}
