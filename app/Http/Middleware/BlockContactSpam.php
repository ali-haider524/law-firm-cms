<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockContactSpam
{
    public function handle(Request $request, Closure $next): Response
    {
        if (filled($request->input('company_website'))) {
            abort(422, 'Invalid submission. Please refresh and try again.');
        }

        $startedAt = (int) $request->input('form_started_at', 0);

        if ($startedAt > 0 && (time() - $startedAt) < 1) {
            abort(422, 'Invalid submission. Please refresh and try again.');
        }

        return $next($request);
    }
}
