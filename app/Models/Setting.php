<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    private const CACHE_KEY = 'site_settings';

    /** Every saved setting as key => value, cached until the settings are saved again. */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::pluck('value', 'key')->all());
    }

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Default values from config/settings.php, as key => default. */
    public static function defaults(): array
    {
        return collect(config('settings.groups'))
            ->flatMap(fn ($fields) => collect($fields)->map(fn ($f) => $f[2] ?? null))
            ->all();
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::forgetCache());
        static::deleted(fn () => static::forgetCache());
    }
}
