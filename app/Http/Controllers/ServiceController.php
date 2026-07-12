<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'settings' => SiteSetting::publicSettings(),
            'categories' => ServiceCategory::query()
                ->active()
                ->ordered()
                ->with(['publishedServices' => fn ($query) => $query->ordered()])
                ->get(),
            'featuredServices' => Service::query()
                ->published()
                ->where('is_featured', true)
                ->with('category')
                ->ordered()
                ->limit(9)
                ->get(),
        ]);
    }

    public function category(string $slug): View
    {
        $category = ServiceCategory::query()
            ->active()
            ->where('slug', $slug)
            ->with(['publishedServices' => fn ($query) => $query->ordered()])
            ->firstOrFail();

        return view('services.category', compact('category'));
    }

    public function show(string $slug): View
    {
        $service = Service::query()
            ->published()
            ->where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        $relatedServices = Service::query()
            ->published()
            ->whereKeyNot($service->id)
            ->when($service->service_category_id, fn ($query) => $query->where('service_category_id', $service->service_category_id))
            ->with('category')
            ->ordered()
            ->limit(6)
            ->get();

        $caseStudies = CaseStudy::query()
            ->published()
            ->where('service_id', $service->id)
            ->ordered()
            ->limit(3)
            ->get();

        return view('services.show', compact('service', 'relatedServices', 'caseStudies'));
    }
}
