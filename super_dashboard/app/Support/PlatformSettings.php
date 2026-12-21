<?php

namespace App\Support;

use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Cache;

/**
 * Platform-wide settings stored in the platform_settings table, read through one cached lookup.
 *
 *   PlatformSettings::get('default_currency')          // 'USD' until an admin changes it
 *   PlatformSettings::set('default_currency', 'EUR')
 *
 * Unknown keys return the given default, known keys fall back to DEFAULTS.
 */
final class PlatformSettings
{
    public const string CACHE_KEY = 'platform:settings';

    /** Keys the Platform Settings screen manages, with the value used until one is saved. */
    public const array DEFAULTS = [
        'platform_name' => null,          // null → config('app.name')
        'support_email' => null,
        'default_currency' => 'USD',      // currency given to newly created websites
        'new_sites_demo' => true,         // new websites start as demo sites (never indexed by search engines)
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $stored = self::stored();

        if (array_key_exists($key, $stored) && $stored[$key] !== null) {
            return $stored[$key];
        }

        if ($key === 'platform_name') {
            return $default ?? config('app.name');
        }

        return $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function set(string $key, mixed $value): void
    {
        PlatformSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        self::flush();
    }

    /** @param array<string, mixed> $values */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            PlatformSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        self::flush();
    }

    /**
     * Every managed key with its effective value.
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        $values = [];

        foreach (array_keys(self::DEFAULTS) as $key) {
            $values[$key] = self::get($key);
        }

        return $values;
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array<string, mixed> */
    private static function stored(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => PlatformSetting::query()->get(['key', 'value'])
                ->mapWithKeys(fn (PlatformSetting $setting) => [$setting->key => $setting->value])->all());
        } catch (\Throwable) {
            return []; // table not migrated yet
        }
    }
}
