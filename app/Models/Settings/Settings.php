<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class Settings extends Model
{
    use HasFactory;

    protected $table = "settings";

    protected $guarded = [];

    protected $casts = [
        'payload' => 'array',
    ];

    abstract static public function group(): string;

    public static function add($key, $payload)
    {
        if (self::has($key)) {
            return self::set($key, $payload);
        }

        return self::create([
            'group' => static::group(),
            'name' => $key,
            'payload' => $payload ?? '',
        ]) ? $payload : false;
    }

    public static function get($key, $default = null)
    {
        if (self::has($key)) {
            $setting = self::getAllSettings()->where('name', $key)->first();
            return $setting;
        }

        return $default;
    }

    public static function set($key, $payload)
    {
        if ($setting = self::getAllSettings()->where('name', $key)->first()) {
            return $setting->update([
                'group' => static::group(),
                'name' => $key,
                'payload' => $payload ?? '',
            ]);
        }

        return self::add($key, $payload);
    }

    public static function remove($key)
    {
        if (self::has($key)) {
            return self::query()
                ->where('group', '=', static::group())
                ->where('name', '=', $key)
                ->delete();
        }

        return false;
    }

    public static function has($key)
    {
        return (boolean) self::getAllSettings()
            ->whereStrict('name', $key)
            ->count();
    }

    public static function getAllSettings()
    {
        return self::query()->where('group', '=', static::group())->get();
    }
}
