<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicMediaController extends Controller
{
    public function __invoke(Request $request, string $path): BinaryFileResponse
    {
        $path = str_replace('\\', '/', urldecode($path));
        $path = ltrim($path, '/');

        abort_if($path === '' || str_contains($path, '..') || str_contains($path, "\0"), 404);

        abort_unless($this->isAllowedPath($path), 404);

        foreach ($this->candidatePaths($path) as $candidate) {
            if (is_file($candidate)) {
                return response()->file($candidate, [
                    'Cache-Control' => 'public, max-age=604800, immutable',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        abort(404);
    }

    private function isAllowedPath(string $path): bool
    {
        $allowedDirectories = ['site/', 'team/', 'services/', 'posts/', 'case-studies/', 'popups/'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'ico'];

        $startsInAllowedDirectory = collect($allowedDirectories)
            ->contains(fn (string $directory): bool => str_starts_with($path, $directory));

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return $startsInAllowedDirectory && in_array($extension, $allowedExtensions, true);
    }

    /** @return array<int, string> */
    private function candidatePaths(string $path): array
    {
        return [
            storage_path('app/public/'.$path),
            storage_path('app/private/'.$path),
            storage_path('app/'.$path),
            public_path('storage/'.$path),
        ];
    }
}
