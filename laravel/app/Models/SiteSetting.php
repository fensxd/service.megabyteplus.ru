<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    public const KEY_PRICE_DATA = 'price_page_data';
    public const KEY_SEO = 'b2b_seo';
    public const KEY_CALCULATOR = 'calculator_pricing';
    public const KEY_CERTIFICATES = 'b2b_certificates';
    public const KEY_MEDIA = 'b2b_media';
    public const KEY_MAIL = 'b2b_mail';
    public const KEY_NOTIFY_TG = 'b2b_notify_tg';
    public const KEY_NOTIFY_MAX = 'b2b_notify_max';
    protected $fillable = [
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (self $setting): void {
            Cache::forget(self::cacheKey($setting->key));
        });

        static::deleted(function (self $setting): void {
            Cache::forget(self::cacheKey($setting->key));
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        [$rootKey, $nestedPath] = array_pad(explode('.', $key, 2), 2, null);
        $data = Cache::rememberForever(self::cacheKey($rootKey), function () use ($rootKey) {
            return static::query()->where('key', $rootKey)->value('value');
        });

        if ($data === null) {
            return $default;
        }

        if (is_string($data)) {
            $decoded = json_decode($data, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data = $decoded;
            }
        }

        if ($nestedPath !== null && is_array($data)) {
            return Arr::get($data, $nestedPath, $default);
        }

        return $data;
    }

    public static function setValue(string $key, mixed $value): self
    {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    private static function cacheKey(string $key): string
    {
        return "site_setting_{$key}";
    }
}
