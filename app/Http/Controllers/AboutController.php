<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('about', [
            'settings' => SiteSetting::publicSettings(),
            'achievements' => Achievement::query()->active()->ordered()->get(),
            'teamMembers' => TeamMember::query()->active()->ordered()->get(),
        ]);
    }
}
