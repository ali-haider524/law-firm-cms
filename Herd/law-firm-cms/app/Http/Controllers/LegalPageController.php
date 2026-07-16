<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class LegalPageController extends Controller
{
    public function privacy(): View
    {
        return view('legal.privacy', ['settings' => SiteSetting::publicSettings()]);
    }

    public function terms(): View
    {
        return view('legal.terms', ['settings' => SiteSetting::publicSettings()]);
    }

    public function disclaimer(): View
    {
        return view('legal.disclaimer', ['settings' => SiteSetting::publicSettings()]);
    }
}
