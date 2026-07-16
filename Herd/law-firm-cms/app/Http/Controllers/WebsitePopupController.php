<?php

namespace App\Http\Controllers;

use App\Models\WebsitePopup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

class WebsitePopupController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            if (! Schema::hasTable('website_popups')) {
                return $this->emptyResponse();
            }

            $isHomePage = $request->boolean('home') || $request->query('path') === '/';

            $popup = WebsitePopup::query()
                ->currentlyVisible($isHomePage)
                ->first();

            if (! $popup) {
                return $this->emptyResponse();
            }

            return response()->json([
                'active' => true,
                'id' => $popup->getKey(),
                'version' => optional($popup->updated_at)->timestamp ?? $popup->getKey(),
                'html' => view('partials.website-popup', [
                    'activePopup' => $popup,
                ])->render(),
            ])->withHeaders($this->noCacheHeaders());
        } catch (Throwable $exception) {
            report($exception);

            return $this->emptyResponse();
        }
    }

    private function emptyResponse(): JsonResponse
    {
        return response()->json([
            'active' => false,
            'html' => null,
        ])->withHeaders($this->noCacheHeaders());
    }

    /** @return array<string, string> */
    private function noCacheHeaders(): array
    {
        return [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'X-Robots-Tag' => 'noindex, nofollow',
        ];
    }
}
