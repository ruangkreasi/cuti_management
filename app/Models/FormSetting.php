<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormSetting extends Model
{
    protected $fillable = ['setting_key', 'setting_value'];

    /**
     * Get a setting value by its key, with an optional default.
     */
    public static function getValue(string $key, string $default = ''): string
    {
        $setting = static::where('setting_key', $key)->first();
        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Retrieve all settings as a key-value array.
     */
    public static function allAsArray(): array
    {
        return static::pluck('setting_value', 'setting_key')->toArray();
    }
}
