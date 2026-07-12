<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact.create', [
            'siteSettings' => SiteSetting::publicSettings(),
            'services' => Service::query()->published()->ordered()->get(['title']),
        ]);
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->safe()->only([
            'name',
            'email',
            'phone',
            'service_interest',
            'subject',
            'message',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = Str::limit((string) $request->userAgent(), 500, '');
        $validated['referrer'] = Str::limit((string) $request->headers->get('referer'), 500, '');
        $validated['source'] = 'website';
        $validated['status'] = 'new';

        ContactMessage::create($validated);

        return back()->with('status', 'Thank you. Your consultation request has been received securely. Our team will contact you soon.');
    }
}
