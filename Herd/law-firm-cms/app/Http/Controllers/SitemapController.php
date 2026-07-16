<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Post;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', [
                'categories' => ServiceCategory::query()->active()->get(['slug', 'updated_at']),
                'services' => Service::query()->published()->get(['slug', 'updated_at']),
                'posts' => Post::query()->published()->get(['slug', 'updated_at']),
                'caseStudies' => CaseStudy::query()->published()->get(['slug', 'updated_at']),
            ])
            ->header('Content-Type', 'application/xml');
    }
}
