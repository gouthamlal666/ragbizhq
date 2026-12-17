<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = [];

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    public static function all_cached(): array
    {
        // Kept on the app instance for the rest of the request, so a page that reads fifty settings asks the cache once.
        if (! app()->bound('settings.memo')) {
            app()->instance('settings.memo', Cache::rememberForever('settings', fn () => static::pluck('value', 'key')->all()));
        }

        return app('settings.memo');
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::all_cached()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
        app()->forgetInstance('settings.memo');
    }
}
