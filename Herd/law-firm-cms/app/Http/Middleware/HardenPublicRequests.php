<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HardenPublicRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin*') && ! $request->is('livewire*')) {
            if (strlen((string) $request->getQueryString()) > 1600) {
                abort(414, 'Request query is too long.');
            }

            if (strlen($request->getRequestUri()) > 2200) {
                abort(414, 'Request URI is too long.');
            }

            foreach ($request->query->all() as $key => $value) {
                $queryText = $this->stringify($value);
                $combined = (string) $key.' '.$queryText;

                if (
                    $this->containsUnsafeCharacters((string) $key)
                    || $this->containsUnsafeCharacters($queryText)
                    || $this->looksLikeQueryProbe($combined)
                ) {
                    abort(400, 'Invalid request.');
                }
            }
        }

        return $next($request);
    }

    private function stringify(mixed $value): string
    {
        if (is_array($value)) {
            return implode(' ', array_map(fn (mixed $item): string => $this->stringify($item), $value));
        }

        return is_scalar($value) || $value === null ? (string) $value : '';
    }

    private function containsUnsafeCharacters(string $value): bool
    {
        return str_contains($value, "\0") || str_contains($value, "\r") || str_contains($value, "\n");
    }

    private function looksLikeQueryProbe(string $value): bool
    {
        $value = strtolower(urldecode($value));

        $patterns = [
            '/(<script|<iframe|javascript:|onerror\s*=|onload\s*=)/i',
            '/(\bunion\b\s+\bselect\b|\bselect\b.+\bfrom\b|\binformation_schema\b)/i',
            '/(\bdrop\b\s+\btable\b|\binsert\b\s+\binto\b|\bdelete\b\s+\bfrom\b|\bupdate\b.+\bset\b)/i',
            '/(\bor\b\s+1\s*=\s*1|\band\b\s+1\s*=\s*1|--|\/\*|\*\/|;\s*--)/i',
            '/(\.\.\/|\.\.\\\\|\/etc\/passwd|cmd\.exe|powershell)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value) === 1) {
                return true;
            }
        }

        return false;
    }
}
