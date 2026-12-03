<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public function getRouteKeyName(): string
    {
        return 'key';
    }

    /**
     * Ambil nilai pengaturan dengan cache.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = Cache::rememberForever('settings.all', function () {
            return self::query()->pluck('value', 'key')->all();
        });

        return $settings[$key] ?? $default;
    }

    public static function put(string $key, mixed $value, string $group = 'umum'): self
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value, 'group' => $group]
        );

        Cache::forget('settings.all');

        return $setting;
    }

    public static function allCached(): array
    {
        return Cache::rememberForever('settings.all', function () {
            return self::query()->pluck('value', 'key')->all();
        });
    }

    /**
     * Ambil pengaturan yang disimpan sebagai JSON (mis. daftar misi).
     */
    public static function array(string $key): array
    {
        $value = self::get($key);

        if (! is_string($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }
}
