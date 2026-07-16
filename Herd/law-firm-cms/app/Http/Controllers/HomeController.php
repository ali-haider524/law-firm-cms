<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\CaseStudy;
use App\Models\Post;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $serviceCategories = ServiceCategory::query()
            ->active()
            ->ordered()
            ->with(['publishedServices' => fn ($query) => $query->ordered()->limit(8)])
            ->get();

        $featuredServices = Service::query()
            ->published()
            ->where('is_featured', true)
            ->with('category')
            ->ordered()
            ->limit(8)
            ->get();

        if ($featuredServices->isEmpty()) {
            $featuredServices = $serviceCategories->flatMap->publishedServices->take(8)->values();
        }

        return view('home', [
            'settings' => SiteSetting::publicSettings(),
            'serviceCategories' => $serviceCategories,
            'featuredServices' => $featuredServices,
            'teamMembers' => TeamMember::query()->active()->ordered()->limit(6)->get(),
            'achievements' => Achievement::query()->active()->ordered()->limit(8)->get(),
            'testimonials' => Testimonial::query()->active()->ordered()->limit(6)->get(),
            'caseStudies' => CaseStudy::query()
                ->published()
                ->where('is_featured', true)
                ->with('service')
                ->ordered()
                ->limit(3)
                ->get(),
            'latestPosts' => Post::query()
                ->published()
                ->with('category')
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
