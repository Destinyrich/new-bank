<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    public static function all_(): array
    {
        return Cache::rememberForever('bank.settings', function () {
            try {
                return static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public static function get(string $key, $default = null)
    {
        $all = static::all_();

        return array_key_exists($key, $all) && $all[$key] !== null ? $all[$key] : $default;
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('bank.settings');
    }

    public static function putMany(array $data): void
    {
        foreach ($data as $k => $v) {
            static::updateOrCreate(['key' => $k], ['value' => is_bool($v) ? (int) $v : $v]);
        }
        Cache::forget('bank.settings');
    }
}
