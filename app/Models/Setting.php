<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const EXCHANGE_RATE = 'exchange_rate';

    public const COMPANY_NAME = 'company_name';

    public const CURRENCY_LABEL = 'currency_label';

    public const DEFAULT_RATE = 4.85;

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
    }

    /**
     * @return array<string, string|null>
     */
    public static function allValues(): array
    {
        return Cache::rememberForever('settings.all', fn () => static::query()->pluck('value', 'key')->all());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = static::allValues()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function exchangeRate(): float
    {
        return max(0.0001, (float) static::get(self::EXCHANGE_RATE, self::DEFAULT_RATE));
    }

    public static function companyName(): string
    {
        return (string) static::get(self::COMPANY_NAME, 'وكالة إعلانات');
    }
}
