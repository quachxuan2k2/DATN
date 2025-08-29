<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public static function booted()
    {
        static::saved(function () {
            Cache::forget('settings');
            Cache::rememberForever('settings', function () {
                return self::pluck('value', 'key')->toArray();
            });
        });
    }

    public static function get($key, $default = null)
    {
        $settings = Cache::rememberForever('settings', function () {
            return self::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }
}
