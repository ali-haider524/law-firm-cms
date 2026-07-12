<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

class SiteSetting extends Model
{
    public const PUBLIC_CACHE_KEY = 'public.site-settings';
    public const NAV_CACHE_KEY = 'public.nav.services';

    protected $fillable = [
        'group',
        'key',
        'label',
        'value',
        'type',
        'sort_order',
        'is_public',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_public' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::forgetCache());
        static::deleted(fn () => static::forgetCache());
    }

    public static function value(string $key, mixed $default = null): mixed
    {
        $settings = static::publicSettings();

        return $settings[$key] ?? $default;
    }

    /**
     * Return public settings as a plain scalar array only.
     *
     * This method intentionally rejects old object cache values so public pages
     * never crash with __PHP_Incomplete_Class after code/resource changes.
     */
    public static function publicSettings(): array
    {
        $cacheKey = static::PUBLIC_CACHE_KEY;

        try {
            $cached = Cache::get($cacheKey);
        } catch (Throwable) {
            $cached = null;
        }

        if ($cached instanceof Collection) {
            $cached = $cached->toArray();
        }

        if (is_array($cached) && static::isPlainSettingArray($cached)) {
            return static::normalizeSettingsArray($cached);
        }

        if ($cached !== null) {
            static::forgetCache();
        }

        try {
            $settings = static::query()
                ->where('is_public', true)
                ->orderBy('sort_order')
                ->pluck('value', 'key')
                ->toArray();
        } catch (Throwable) {
            $settings = [];
        }

        $settings = static::normalizeSettingsArray($settings);

        try {
            Cache::put($cacheKey, $settings, now()->addMinutes(30));
        } catch (Throwable) {
            // Database cache may not exist during first install; ignore safely.
        }

        return $settings;
    }

    public static function textValue(array $settings, string $key, string $default = ''): string
    {
        $value = $settings[$key] ?? $default;

        if (is_scalar($value) || $value === null) {
            $value = trim((string) $value);

            return $value !== '' ? $value : $default;
        }

        return $default;
    }

    public static function assetUrl(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $path = trim((string) $value);

        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, '/')) {
            return $path;
        }

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    public static function hexColor(mixed $value, string $default): string
    {
        if (! is_scalar($value)) {
            return $default;
        }

        $value = trim((string) $value);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? $value : $default;
    }

    public static function fontStack(mixed $value): string
    {
        $allowed = [
            'Inter' => 'Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            'System' => 'ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            'Serif' => 'Georgia, "Times New Roman", serif',
            'Professional Sans' => '"Aptos", "Segoe UI", Inter, ui-sans-serif, system-ui, sans-serif',
            'Classic Legal' => 'Georgia, "Times New Roman", serif',
        ];

        $key = is_scalar($value) ? trim((string) $value) : 'Inter';

        return $allowed[$key] ?? $allowed['Inter'];
    }


    /** @return array<string, string> */
    public static function themeOptions(): array
    {
        return \App\Support\SiteTheme::options();
    }

    public static function forgetCache(): void
    {
        try {
            Cache::forget(static::PUBLIC_CACHE_KEY);
            Cache::forget(static::NAV_CACHE_KEY);
        } catch (Throwable) {
            // Cache table may not exist during installation.
        }
    }

    private static function isPlainSettingArray(array $settings): bool
    {
        foreach ($settings as $value) {
            if (! is_scalar($value) && $value !== null) {
                return false;
            }
        }

        return true;
    }

    private static function normalizeSettingsArray(array $settings): array
    {
        $normalized = [];

        foreach ($settings as $key => $value) {
            $normalized[(string) $key] = (is_scalar($value) || $value === null) ? (string) ($value ?? '') : '';
        }

        return $normalized;
    }
}
