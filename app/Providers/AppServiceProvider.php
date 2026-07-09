<?php

namespace App\Providers;

use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('contact', function (Request $request) {
            return [
                Limit::perMinute(3)->by('contact:'.$request->ip()),
                Limit::perHour(15)->by('contact-hour:'.$request->ip()),
            ];
        });

        View::composer('layouts.site', function ($view): void {
            $siteSettings = $this->siteSettings();
            $navCategories = $this->navCategories();

            $firmName = SiteSetting::textValue($siteSettings, 'firm_name', 'Law Firm CMS');
            $phone = SiteSetting::textValue($siteSettings, 'phone', '+92 300 0000000');
            $email = SiteSetting::textValue($siteSettings, 'email', 'info@example.com');
            $whatsapp = SiteSetting::textValue($siteSettings, 'whatsapp', '923000000000');
            $address = SiteSetting::textValue($siteSettings, 'address', 'Lahore, Pakistan');

            $view->with([
                'navCategories' => $navCategories,
                'siteSettings' => $siteSettings,
                'firmName' => $firmName,
                'phone' => $phone,
                'email' => $email,
                'whatsapp' => $whatsapp,
                'address' => $address,
                'logoUrl' => SiteSetting::assetUrl($siteSettings['logo'] ?? null),
                'faviconUrl' => SiteSetting::assetUrl($siteSettings['favicon'] ?? null),
                'brandMarkText' => SiteSetting::textValue($siteSettings, 'brand_mark_text', mb_substr($firmName, 0, 2)),
                'headerCtaLabel' => SiteSetting::textValue($siteSettings, 'header_cta_label', 'Get Consultation'),
                'footerDescription' => SiteSetting::textValue($siteSettings, 'footer_description', 'Professional legal, tax, corporate registration, compliance, intellectual property, and business advisory support.'),
                'ctaEyebrow' => SiteSetting::textValue($siteSettings, 'cta_eyebrow', 'Confidential Consultation'),
                'ctaTitle' => SiteSetting::textValue($siteSettings, 'cta_title', 'Need legal, tax, registration, or compliance support?'),
                'ctaText' => SiteSetting::textValue($siteSettings, 'cta_text', 'Send a secure inquiry. Your lead is saved inside the private admin CMS and can be tracked by status and internal notes.'),
                'ctaButtonLabel' => SiteSetting::textValue($siteSettings, 'cta_button_label', 'Request a Quote'),
                'primaryColor' => SiteSetting::hexColor($siteSettings['primary_color'] ?? null, '#07182f'),
                'secondaryColor' => SiteSetting::hexColor($siteSettings['secondary_color'] ?? null, '#0e2a52'),
                'accentColor' => SiteSetting::hexColor($siteSettings['accent_color'] ?? null, '#b9852b'),
                'siteFontStack' => SiteSetting::fontStack($siteSettings['font_family'] ?? null),
            ]);
        });
    }

    private function siteSettings(): array
    {
        $settings = SiteSetting::publicSettings();

        if ($settings instanceof Collection) {
            return $settings->toArray();
        }

        return is_array($settings) ? $settings : [];
    }

    private function navCategories(): Collection
    {
        $cacheKey = SiteSetting::NAV_CACHE_KEY;

        try {
            $cached = Cache::get($cacheKey);
        } catch (Throwable) {
            $cached = null;
        }

        if ($cached instanceof Collection) {
            return $cached;
        }

        if ($cached !== null) {
            try {
                Cache::forget($cacheKey);
            } catch (Throwable) {
                // Ignore broken cache drivers during installation.
            }
        }

        try {
            $categories = ServiceCategory::query()
                ->active()
                ->ordered()
                ->with(['publishedServices' => fn ($query) => $query->ordered()->limit(10)])
                ->get();
        } catch (Throwable) {
            return collect();
        }

        try {
            Cache::put($cacheKey, $categories, now()->addMinutes(30));
        } catch (Throwable) {
            // Cache table may not exist during first install.
        }

        return $categories;
    }
}
