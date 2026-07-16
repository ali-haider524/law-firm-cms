<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\SiteSetting;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(): View
    {
        return view('case-studies.index', [
            'settings' => SiteSetting::publicSettings(),
            'caseStudies' => CaseStudy::query()
                ->published()
                ->with('service')
                ->ordered()
                ->paginate(9),
        ]);
    }

    public function show(string $slug): View
    {
        $caseStudy = CaseStudy::query()
            ->published()
            ->where('slug', $slug)
            ->with('service')
            ->firstOrFail();

        return view('case-studies.show', ['caseStudy' => $caseStudy, 'settings' => SiteSetting::publicSettings()]);
    }
}
