@php
    use Illuminate\Support\Str;

    $settings = is_array($siteSettings ?? null)
        ? $siteSettings
        : (($siteSettings ?? null) instanceof \Illuminate\Support\Collection ? $siteSettings->toArray() : []);

    $pageTitle = $title ?? ($firmName ?? 'Quick Legal Corporation');
    $pageDescription = $metaDescription ?? ($settings['meta_description'] ?? 'Quick Legal Corporation provides corporate legal, tax, registration, compliance, PSEB, IP and business advisory support in Pakistan.');
    $metaRobots = $robots ?? (request()->routeIs('search') ? 'noindex,follow' : 'index,follow');
    $cleanWhatsapp = \App\Models\SiteSetting::whatsappNumber($whatsapp ?? '');
    $schemaPhone = preg_replace('/\s+/', '', $phone ?? '');
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => $firmName ?? 'Quick Legal Corporation',
        'url' => url('/'),
        'description' => Str::limit(strip_tags($pageDescription), 240, ''),
        'areaServed' => 'Pakistan',
        'telephone' => $schemaPhone,
        'email' => $email ?? null,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $address ?? 'Pakistan',
            'addressCountry' => 'PK',
        ],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $primaryColor ?? '#07182f' }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($pageDescription), 160, '') }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $firmName ?? 'Quick Legal Corporation' }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($pageDescription), 160, '') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    @if (! empty($faviconUrl))
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    {{-- Public CSS fallback keeps the local Herd site styled even when Vite dev server is not running. --}}
    <link rel="stylesheet" href="{{ asset('css/lawfirm.css') }}?v={{ file_exists(public_path('css/lawfirm.css')) ? filemtime(public_path('css/lawfirm.css')) : '1' }}">
    {{-- Vite assets are also loaded for development HMR and production builds on Hostinger/VPS. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            --site-font: {!! $siteFontStack ?? '"Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif' !!};
            --heading-font: {!! $headingFontStack ?? $siteFontStack ?? '"Segoe UI", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif' !!};
        }
    </style>
    <script defer src="{{ asset('js/lawfirm.js') }}"></script>
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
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
                    <img class="brand-logo" src="{{ $logoUrl }}" alt="{{ $firmName }} logo" loading="eager" decoding="async">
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

    @if (! empty($activePopup))
        @php
            $popupPrimaryUrl = $activePopup->resolvedCtaUrl();
            $popupSecondaryUrl = $activePopup->resolvedSecondaryUrl();
            $popupImageUrl = \App\Support\UploadedMedia::url($activePopup->image);
        @endphp
        <div
            class="site-popup site-popup--{{ $activePopup->theme }}"
            data-site-popup
            data-popup-id="{{ $activePopup->id }}"
            data-popup-frequency="{{ $activePopup->frequency }}"
            data-popup-delay="{{ $activePopup->delay_seconds }}"
            data-popup-dismissible="{{ $activePopup->is_dismissible ? '1' : '0' }}"
            hidden
        >
            <div class="site-popup__backdrop" data-popup-dismiss></div>
            <section
                class="site-popup__dialog"
                role="dialog"
                aria-modal="true"
                aria-labelledby="website-popup-title-{{ $activePopup->id }}"
                aria-describedby="website-popup-message-{{ $activePopup->id }}"
            >
                @if ($activePopup->is_dismissible)
                    <button class="site-popup__close" type="button" data-popup-dismiss aria-label="Close announcement">×</button>
                @endif

                @if ($popupImageUrl)
                    <div class="site-popup__media">
                        <img src="{{ $popupImageUrl }}" alt="{{ $activePopup->title }}" loading="eager" decoding="async">
                    </div>
                @endif

                <div class="site-popup__content">
                    @if ($activePopup->badge_text)
                        <span class="site-popup__badge">{{ $activePopup->badge_text }}</span>
                    @endif
                    <h2 id="website-popup-title-{{ $activePopup->id }}">{{ $activePopup->title }}</h2>
                    <div id="website-popup-message-{{ $activePopup->id }}" class="site-popup__message">{!! nl2br(e($activePopup->message)) !!}</div>

                    @if ($popupPrimaryUrl || $popupSecondaryUrl)
                        <div class="site-popup__actions">
                            @if ($popupPrimaryUrl)
                                <a
                                    class="site-popup__button site-popup__button--primary"
                                    href="{{ $popupPrimaryUrl }}"
                                    data-popup-action
                                    @if ($activePopup->cta_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                >{{ $activePopup->cta_label ?: 'Learn More' }}</a>
                            @endif
                            @if ($popupSecondaryUrl)
                                <a class="site-popup__button site-popup__button--secondary" href="{{ $popupSecondaryUrl }}" data-popup-action>{{ $activePopup->secondary_label ?: 'Contact Us' }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            </section>
        </div>
    @endif

</body>
</html>
