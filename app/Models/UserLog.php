<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class UserLog extends Model
{
    protected $table = 'user_logs';
    protected $primaryKey = 'user_log_id';

    protected $fillable = [
        'user_id',
        'log_type',
        'log_description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Catat aktivitas / perubahan user ke tabel user_logs secara aman.
     */
    public static function record(?int $userId, string $logType, string $description): ?self
    {
        if (empty($userId)) {
            return null;
        }

        try {
            if (!Schema::hasTable('user_logs')) {
                return null;
            }

            return static::create([
                'user_id' => $userId,
                'log_type' => $logType,
                'log_description' => $description,
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
