<?php

namespace App\Support;

class SafeHtml
{
    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button)[^>]*>.*?</\\1>#is', '', $html) ?? '';
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';
        $html = preg_replace('/\s(href|src)\s*=\s*("|\')\s*javascript:[^"\']*("|\')/i', '', $html) ?? '';

        return strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><a><table><thead><tbody><tr><th><td>');
    }
}
