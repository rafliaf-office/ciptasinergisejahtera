<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialSetting extends Model
{
    protected $table = 'financial_settings';

    protected $fillable = [
        'setting_key',
        'setting_value',
        'setting_group',
        'description',
    ];

    /**
     * Get setting value by key with fallback default
     */
    public static function getVal(string $key, $default = null)
    {
        try {
            $record = static::where('setting_key', $key)->first();
            return $record ? $record->setting_value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Set or update setting value by key
     */
    public static function setVal(string $key, $value, string $group = 'tax', ?string $description = null)
    {
        try {
            return static::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => (string) $value,
                    'setting_group' => $group,
                    'description' => $description,
                ]
            );
        } catch (\Throwable $e) {
            return null;
        }
    }
}
