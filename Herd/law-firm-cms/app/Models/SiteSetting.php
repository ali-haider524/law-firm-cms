<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Support\UploadedMedia;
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
        static::saving(function (SiteSetting $setting): void {
            $setting->group = Str::of((string) $setting->group)->trim()->lower()->replace([' ', '-'], '_')->toString() ?: 'general';
            $setting->key = Str::of((string) $setting->key)->trim()->lower()->replace([' ', '-'], '_')->toString();
            $setting->type = Str::of((string) $setting->type)->trim()->lower()->replace([' ', '-'], '_')->toString() ?: 'text';

            if ($setting->key === 'whatsapp') {
                $setting->value = static::whatsappNumber($setting->value);
            }

            if ($setting->type === 'email' || $setting->key === 'email') {
                $setting->value = strtolower(trim((string) $setting->value));
            }
        });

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
        return UploadedMedia::url($value);
    }

    public static function whatsappNumber(mixed $value): string
    {
        if (! is_scalar($value)) {
            return '';
        }

        $digits = preg_replace('/\D+/', '', (string) $value) ?: '';

        if ($digits === '') {
            return '';
        }

        if (Str::startsWith($digits, '0092')) {
            $digits = '92'.substr($digits, 4);
        }

        if (Str::startsWith($digits, '0') && strlen($digits) >= 11) {
            $digits = '92'.substr($digits, 1);
        }

        if (Str::startsWith($digits, '3') && strlen($digits) === 10) {
            $digits = '92'.$digits;
        }

        return $digits;
    }

    public static function hexColor(mixed $value, string $default): string
    {
        if (! is_scalar($value)) {
            return $default;
        }

        $value = trim((string) $value);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? $value : $default;
    }

    /**
     * Resolve the public-site typography choice saved by the admin.
     *
     * Body and heading stacks are intentionally separated so the
     * "Classic Legal" option can keep readable sans-serif body copy while
     * using a restrained serif for headings. Every option has reliable
     * system fallbacks, so it also works before/without a Vite dev server.
     *
     * @return array{body: string, heading: string}
     */
    public static function fontStacks(mixed $value): array
    {
        $allowed = [
            'Professional Sans' => [
                'body' => '"Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif',
                'heading' => '"Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif',
            ],
            'Inter' => [
                'body' => 'Arial, Helvetica, ui-sans-serif, system-ui, sans-serif',
                'heading' => 'Arial, Helvetica, ui-sans-serif, system-ui, sans-serif',
            ],
            'System' => [
                'body' => 'ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
                'heading' => 'ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            ],
            'Classic Legal' => [
                'body' => '"Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif',
                'heading' => 'Georgia, Cambria, "Times New Roman", serif',
            ],
            'Serif' => [
                'body' => 'Georgia, Cambria, "Times New Roman", serif',
                'heading' => 'Georgia, Cambria, "Times New Roman", serif',
            ],
        ];

        $key = is_scalar($value) ? trim((string) $value) : 'Professional Sans';

        return $allowed[$key] ?? $allowed['Professional Sans'];
    }

    /**
     * Backward-compatible helper used by older code/custom integrations.
     */
    public static function fontStack(mixed $value): string
    {
        return static::fontStacks($value)['body'];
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
