<?php

namespace App\Support;

use Illuminate\Support\Str;

class UploadedMedia
{
    public static function url(mixed $path): ?string
    {
        if (! is_scalar($path)) {
            return null;
        }

        $path = trim((string) $path);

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
            $path = Str::after($path, 'storage/');
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        return url('media/'.static::encodePath($path));
    }


    public static function fallbackUrl(mixed $path): ?string
    {
        if (! is_scalar($path)) {
            return null;
        }

        $path = trim((string) $path);

        if ($path === '' || Str::startsWith($path, ['http://', 'https://', '//', '/'])) {
            return null;
        }

        if (Str::startsWith($path, 'storage/')) {
            $path = Str::after($path, 'storage/');
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        return asset('storage/'.static::encodePath($path));
    }

    private static function encodePath(string $path): string
    {
        return collect(explode('/', $path))
            ->map(fn (string $segment): string => rawurlencode($segment))
            ->implode('/');
    }
}
