<?php

namespace App\Providers;

use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use App\Models\WebsitePopup;
use App\Support\SiteTheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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

        RateLimiter::for('search', function (Request $request) {
            return [
                Limit::perMinute(20)->by('search:'.$request->ip()),
                Limit::perHour(200)->by('search-hour:'.$request->ip()),
            ];
        });

        View::composer('layouts.site', function ($view): void {
            $siteSettings = $this->siteSettings();
            $navCategories = $this->navCategories();

            $firmName = SiteSetting::textValue($siteSettings, 'firm_name', 'Quick Legal Corporation');
            $phone = SiteSetting::textValue($siteSettings, 'phone', '+92 300 0000000');
            $email = SiteSetting::textValue($siteSettings, 'email', 'info@quicklegal.example');
            $whatsapp = SiteSetting::textValue($siteSettings, 'whatsapp', '923000000000');
            $address = SiteSetting::textValue($siteSettings, 'address', 'Lahore, Pakistan');

            $themePreset = SiteSetting::textValue($siteSettings, 'theme_preset', 'royal_navy_gold');
            $theme = SiteTheme::resolve($themePreset);
            $typography = SiteSetting::fontStacks($siteSettings['font_family'] ?? null);

            if ($themePreset === 'custom') {
                $theme['primary'] = SiteSetting::hexColor($siteSettings['primary_color'] ?? null, $theme['primary']);
                $theme['secondary'] = SiteSetting::hexColor($siteSettings['secondary_color'] ?? null, $theme['secondary']);
                $theme['accent'] = SiteSetting::hexColor($siteSettings['accent_color'] ?? null, $theme['accent']);
            }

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
                'footerDescription' => SiteSetting::textValue($siteSettings, 'footer_description', 'Quick Legal Corporation provides professional legal, tax, corporate registration, PSEB, IP, compliance and business advisory support across Pakistan.'),
                'ctaEyebrow' => SiteSetting::textValue($siteSettings, 'cta_eyebrow', 'Confidential Consultation'),
                'ctaTitle' => SiteSetting::textValue($siteSettings, 'cta_title', 'Need legal, tax, registration, or compliance support?'),
                'ctaText' => SiteSetting::textValue($siteSettings, 'cta_text', 'Send a secure inquiry. Your lead is saved inside the private admin CMS and can be tracked by status and internal notes.'),
                'ctaButtonLabel' => SiteSetting::textValue($siteSettings, 'cta_button_label', 'Request a Quote'),
                'themePreset' => $themePreset,
                'themeName' => $theme['name'] ?? 'Royal Navy & Gold',
                'primaryColor' => $theme['primary'],
                'secondaryColor' => $theme['secondary'],
                'accentColor' => $theme['accent'],
                'accentColor2' => $theme['accent_2'] ?? '#e0b461',
                'inkColor' => $theme['ink'] ?? '#172033',
                'mutedColor' => $theme['muted'] ?? '#64748b',
                'paperColor' => $theme['paper'] ?? '#f7f8fb',
                'softColor' => $theme['soft'] ?? '#eef3f9',
                'footerColor' => $theme['footer'] ?? '#050b17',
                'siteFontStack' => $typography['body'],
                'headingFontStack' => $typography['heading'],
                'searchPlaceholder' => SiteSetting::textValue($siteSettings, 'search_placeholder', 'Search NTN, tax return, SECP, PSEB, trademark...'),
                'highlightBadge' => SiteSetting::textValue($siteSettings, 'highlight_badge', 'Quick Service Desk'),
                'highlightTitle' => SiteSetting::textValue($siteSettings, 'highlight_title', 'Fast-track registrations, tax, and corporate compliance support'),
                'highlightText' => SiteSetting::textValue($siteSettings, 'highlight_text', 'Prominent service guidance, private lead handling, and CMS-managed content for every practice area.'),
                'activePopup' => $this->activePopup(),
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

    private function activePopup(): ?WebsitePopup
    {
        try {
            if (! Schema::hasTable('website_popups')) {
                return null;
            }

            return WebsitePopup::query()
                ->currentlyVisible(request()->routeIs('home') || request()->is('/'))
                ->first();
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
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
