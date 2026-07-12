@php
    use Illuminate\Support\Str;

    $settings = is_array($siteSettings ?? null)
        ? $siteSettings
        : (($siteSettings ?? null) instanceof \Illuminate\Support\Collection ? $siteSettings->toArray() : []);

    $pageTitle = $title ?? ($firmName ?? 'Law Firm CMS');
    $pageDescription = $metaDescription ?? ($settings['meta_description'] ?? 'Corporate legal, tax, registration, compliance, and advisory services.');
    $metaRobots = $robots ?? (request()->routeIs('search') ? 'noindex,follow' : 'index,follow');
    $cleanWhatsapp = preg_replace('/\D+/', '', $whatsapp ?? '');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($pageDescription), 160, '') }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if (! empty($faviconUrl))
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/lawfirm.css') }}">
    <style>
        :root {
            --navy: {{ $primaryColor ?? '#07182f' }};
            --navy-2: {{ $secondaryColor ?? '#0e2a52' }};
            --gold: {{ $accentColor ?? '#b9852b' }};
            --gold-2: {{ $accentColor2 ?? '#e0b461' }};
            --ink: {{ $inkColor ?? '#172033' }};
            --muted: {{ $mutedColor ?? '#64748b' }};
            --paper: {{ $paperColor ?? '#f7f8fb' }};
            --soft: {{ $softColor ?? '#eef3f9' }};
            --footer: {{ $footerColor ?? '#050b17' }};
            --site-font: {!! $siteFontStack ?? 'Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif' !!};
            --heading-font: var(--site-font);
        }
    </style>
    <script defer src="{{ asset('js/lawfirm.js') }}"></script>
</head>
<body class="theme-{{ $themePreset ?? 'royal_navy_gold' }}">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="topbar">
        <div class="container topbar-inner">
            @if ($phone)<a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>@endif
            @if ($email)<a href="mailto:{{ $email }}">{{ $email }}</a>@endif
            @if ($address)<span>{{ $address }}</span>@endif
        </div>
    </div>

    <header class="site-header" data-site-header>
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $firmName }} home">
                @if (! empty($logoUrl))
                    <img class="brand-logo" src="{{ $logoUrl }}" alt="{{ $firmName }} logo">
                @else
                    <span class="brand-mark">{{ Str::upper(Str::limit($brandMarkText ?? Str::substr($firmName, 0, 2), 3, '')) }}</span>
                @endif
                <span class="brand-text">{{ $firmName }}</span>
            </a>

            <button class="mobile-toggle" type="button" data-mobile-toggle aria-label="Open menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="main-nav" data-main-nav aria-label="Main navigation">
                <a @class(['active' => request()->routeIs('home')]) href="{{ route('home') }}">Home</a>
                <a @class(['active' => request()->routeIs('about')]) href="{{ route('about') }}">About</a>
                <a @class(['active' => request()->routeIs('services.*')]) href="{{ route('services.index') }}">Services</a>
                <div class="dropdown">
                    <button type="button" aria-haspopup="true">Practice Areas</button>
                    <div class="dropdown-menu mega-menu">
                        @forelse ($navCategories as $category)
                            <div class="mega-section">
                                <a class="mega-title" href="{{ route('services.category', $category->slug) }}">{{ $category->name }}</a>
                                @forelse ($category->publishedServices as $navService)
                                    <a href="{{ route('services.show', $navService->slug) }}">{{ $navService->title }}</a>
                                @empty
                                    <span>No published services yet.</span>
                                @endforelse
                            </div>
                        @empty
                            <div class="mega-section"><span>Add service categories from the admin panel.</span></div>
                        @endforelse
                    </div>
                </div>
                <a @class(['active' => request()->routeIs('case-studies.*')]) href="{{ route('case-studies.index') }}">Case Studies</a>
                <a @class(['active' => request()->routeIs('blog.*')]) href="{{ route('blog.index') }}">Insights</a>
                <a @class(['active' => request()->routeIs('contact.*')]) href="{{ route('contact.create') }}">Contact</a>
                <a class="mobile-nav-cta" href="{{ route('contact.create') }}">{{ $headerCtaLabel ?? 'Get Consultation' }}</a>
            </nav>

            <a class="btn btn-primary header-cta" href="{{ route('contact.create') }}">{{ $headerCtaLabel ?? 'Get Consultation' }}</a>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <section class="cta">
        <div class="container cta-inner">
            <div>
                <p class="eyebrow">{{ $ctaEyebrow ?? 'Confidential Consultation' }}</p>
                <h2>{{ $ctaTitle ?? 'Need legal, tax, registration, or compliance support?' }}</h2>
                <p>{{ $ctaText ?? 'Send a secure inquiry. Your lead is saved inside the private admin CMS and can be tracked by status and internal notes.' }}</p>
            </div>
            <a class="btn btn-light" href="{{ route('contact.create') }}">{{ $ctaButtonLabel ?? 'Request a Quote' }}</a>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h3>{{ $firmName }}</h3>
                <p>{{ $footerDescription ?? 'Professional legal, tax, corporate registration, compliance, intellectual property, and business advisory support.' }}</p>
            </div>
            <div>
                <h4>Services</h4>
                @forelse ($navCategories->take(6) as $category)
                    <a href="{{ route('services.category', $category->slug) }}">{{ $category->name }}</a>
                @empty
                    <a href="{{ route('services.index') }}">All Services</a>
                @endforelse
            </div>
            <div>
                <h4>Quick Links</h4>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('case-studies.index') }}">Case Studies</a>
                <a href="{{ route('blog.index') }}">Legal Insights</a>
                <a href="{{ route('contact.create') }}">Contact</a>
            </div>
            <div>
                <h4>Contact</h4>
                <p>{{ $phone }}</p>
                <p>{{ $email }}</p>
                <p>{{ $address }}</p>
                <div class="footer-legal">
                    <a href="{{ route('privacy') }}">Privacy</a>
                    <a href="{{ route('terms') }}">Terms</a>
                    <a href="{{ route('disclaimer') }}">Disclaimer</a>
                </div>
            </div>
        </div>
        <div class="container footer-bottom">© {{ date('Y') }} {{ $firmName }}. All rights reserved. Website information is general guidance and not a substitute for professional advice.</div>
    </footer>

    @if ($cleanWhatsapp)
        <a class="whatsapp" href="https://wa.me/{{ $cleanWhatsapp }}" target="_blank" rel="noopener">WhatsApp Consultation</a>
    @endif
</body>
</html>
