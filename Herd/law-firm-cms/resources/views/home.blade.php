@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.site', [
    'title' => ($settings['firm_name'] ?? 'Quick Legal Corporation') . ' | Corporate Legal, Tax & Registration Experts',
    'metaDescription' => $settings['meta_description'] ?? 'Professional legal, tax, registration, compliance, and corporate advisory services.'
])

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">{{ $settings['hero_eyebrow'] ?? 'Quick Legal • Tax • SECP • PSEB • IP' }}</p>
            <h1>{{ $settings['hero_title'] ?? 'Fast, professional corporate legal and tax solutions in Pakistan' }}</h1>
            <p class="lead">{{ $settings['hero_subtitle'] ?? 'We help individuals, startups, software houses and companies handle NTN, filer support, tax returns, SECP registrations, PSEB, IP protection and compliance with clear process guidance.' }}</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('contact.create') }}">{{ $settings['hero_primary_button'] ?? 'Start Consultation' }}</a>
                <a class="btn btn-secondary" href="{{ route('services.index') }}">{{ $settings['hero_secondary_button'] ?? 'View Services' }}</a>
            </div>
            <form class="hero-search" method="GET" action="{{ route('search') }}" role="search">
                <label class="sr-only" for="hero-search-input">Search services</label>
                <input id="hero-search-input" name="q" maxlength="80" placeholder="{{ $settings['search_placeholder'] ?? 'Search NTN, tax, company registration, PSEB...' }}">
                <button type="submit">Search</button>
            </form>
            <div class="vibrant-card">
                <span>{{ $settings['highlight_badge'] ?? 'Priority Desk' }}</span>
                <strong>{{ $settings['highlight_title'] ?? 'Fast-track registrations, tax, and corporate compliance support' }}</strong>
                <p>{{ $settings['highlight_text'] ?? 'Prominent service guidance, private lead handling, and CMS-managed content for every practice area.' }}</p>
            </div>
        </div>
        <div class="hero-card">
            <span class="card-label">{{ $settings['hero_card_title'] ?? 'Why clients choose us' }}</span>
            <ul>
                @foreach (preg_split('/\r\n|\r|\n/', $settings['hero_card_points'] ?? "Tax, registration and corporate advisory under one roof\nService pages are fully CMS-controlled\nPrivate lead inbox with admin follow-up notes\nResponsive client experience across all screen sizes") as $point)
                    @if (trim($point) !== '')<li>{{ trim($point) }}</li>@endif
                @endforeach
            </ul>
            <div class="security-note">Confidential inquiries are rate-limited, validated, sanitized, and stored in a private admin lead inbox.</div>
        </div>
    </div>
</section>

@if ($achievements->isNotEmpty())
<section class="stats">
    <div class="container stats-grid">
        @foreach ($achievements as $achievement)
            <div class="stat-card">
                <strong>{{ $achievement->metric ?: '✓' }}</strong>
                <span>{{ $achievement->title }}</span>
                @if ($achievement->description)<p>{{ $achievement->description }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="section">
    <div class="container section-head split-head">
        <div>
            <p class="eyebrow">Services</p>
            <h2>{{ $settings['services_heading'] ?? 'Legal and corporate support managed through CMS' }}</h2>
            <p>{{ $settings['services_intro'] ?? 'The admin can publish services, assign categories, add detailed content, requirements, process steps, FAQs, images and SEO data anytime.' }}</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('services.index') }}">View All Services</a>
    </div>
    <div class="container card-grid">
        @forelse ($featuredServices as $service)
            <a class="service-card" href="{{ route('services.show', $service->slug) }}">
                <span>{{ $service->category?->name ?? 'Service' }}</span>
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->short_description ?: 'Complete service details are controlled from the admin panel.' }}</p>
                <strong class="card-link">Read complete details →</strong>
            </a>
        @empty
            <div class="notice-card">Add services from the admin panel to populate this section.</div>
        @endforelse
    </div>
</section>

<section class="section light">
    <div class="container section-head">
        <p class="eyebrow">{{ $settings['practice_eyebrow'] ?? 'Practice Areas' }}</p>
        <h2>{{ $settings['practice_heading'] ?? 'Organized service categories for quick navigation' }}</h2>
        <p>{{ $settings['practice_intro'] ?? 'Service categories automatically power the homepage, service index, dropdown menu and sitemap.' }}</p>
    </div>
    <div class="container category-grid">
        @forelse ($serviceCategories as $category)
            <a class="category-card" href="{{ route('services.category', $category->slug) }}">
                <strong>{{ $category->name }}</strong>
                <p>{{ $category->description ?: 'Add category description from admin panel.' }}</p>
                <span>{{ $category->publishedServices->count() }} services</span>
            </a>
        @empty
            <div class="notice-card">Service categories will appear here.</div>
        @endforelse
    </div>
</section>

<section class="section process-section">
    <div class="container section-head">
        <p class="eyebrow">{{ $settings['process_eyebrow'] ?? 'How it works' }}</p>
        <h2>{{ $settings['process_heading'] ?? 'Simple client journey, controlled by admin content' }}</h2>
    </div>
    <div class="container process-grid">
        <div class="process-card"><span>01</span><h3>{{ $settings['process_step_1_title'] ?? 'Inquiry' }}</h3><p>{{ $settings['process_step_1_text'] ?? 'Client submits a validated consultation request through the secure contact form.' }}</p></div>
        <div class="process-card"><span>02</span><h3>{{ $settings['process_step_2_title'] ?? 'Review' }}</h3><p>{{ $settings['process_step_2_text'] ?? 'Admin reviews the lead, status, service interest and internal notes privately.' }}</p></div>
        <div class="process-card"><span>03</span><h3>{{ $settings['process_step_3_title'] ?? 'Guidance' }}</h3><p>{{ $settings['process_step_3_text'] ?? 'The team shares requirements, documents, process steps and timeline.' }}</p></div>
        <div class="process-card"><span>04</span><h3>{{ $settings['process_step_4_title'] ?? 'Completion' }}</h3><p>{{ $settings['process_step_4_text'] ?? 'The matter is tracked as contacted or closed with confidential follow-up notes.' }}</p></div>
    </div>
</section>

@if ($teamMembers->isNotEmpty())
<section class="section light">
    <div class="container section-head split-head">
        <div>
            <p class="eyebrow">Team</p>
            <h2>{{ $settings['team_heading'] ?? 'People behind the advisory practice' }}</h2>
        </div>
        <a class="btn btn-secondary" href="{{ route('about') }}">About the Firm</a>
    </div>
    <div class="container team-grid">
        @foreach ($teamMembers as $member)
            <article class="team-card">
                @if ($member->photo)
                    <img class="team-photo" src="{{ \App\Support\UploadedMedia::url($member->photo) }}" alt="{{ $member->name }}" loading="lazy" decoding="async" onerror="this.remove(); this.closest('.team-card')?.classList.add('image-missing');">
                    <div class="avatar media-fallback">{{ Str::of($member->name)->substr(0, 1) }}</div>
                @else
                    <div class="avatar">{{ Str::of($member->name)->substr(0, 1) }}</div>
                @endif
                <h3>{{ $member->name }}</h3>
                <p class="muted">{{ $member->designation }}</p>
                <p>{{ Str::limit(strip_tags($member->bio), 170) }}</p>
            </article>
        @endforeach
    </div>
</section>
@endif

@if ($caseStudies->isNotEmpty())
<section class="section">
    <div class="container section-head split-head">
        <div>
            <p class="eyebrow">Case Studies</p>
            <h2>{{ $settings['case_studies_heading'] ?? 'Confidential success highlights' }}</h2>
            <p>Case studies can be published as anonymized client matters to protect confidential information.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('case-studies.index') }}">View Case Studies</a>
    </div>
    <div class="container card-grid">
        @foreach ($caseStudies as $caseStudy)
            <a class="service-card" href="{{ route('case-studies.show', $caseStudy->slug) }}">
                <span>{{ $caseStudy->service?->title ?? 'Case Study' }}</span>
                <h3>{{ $caseStudy->title }}</h3>
                <p>{{ $caseStudy->summary }}</p>
                <strong class="card-link">Read highlight →</strong>
            </a>
        @endforeach
    </div>
</section>
@endif

@if ($latestPosts->isNotEmpty())
<section class="section light">
    <div class="container section-head split-head">
        <div><p class="eyebrow">Insights</p><h2>{{ $settings['insights_heading'] ?? 'Latest legal and compliance posts' }}</h2></div>
        <a class="btn btn-secondary" href="{{ route('blog.index') }}">View Insights</a>
    </div>
    <div class="container card-grid">
        @foreach ($latestPosts as $post)
            <a class="service-card" href="{{ route('blog.show', $post->slug) }}">
                <span>{{ $post->category?->name ?? 'Insight' }}</span>
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->excerpt }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

@if ($testimonials->isNotEmpty())
<section class="section">
    <div class="container section-head">
        <p class="eyebrow">Trust</p>
        <h2>{{ $settings['testimonials_heading'] ?? 'Client feedback' }}</h2>
    </div>
    <div class="container card-grid">
        @foreach ($testimonials as $testimonial)
            <article class="quote-card">
                <p>“{{ $testimonial->content }}”</p>
                <strong>{{ $testimonial->client_name }}</strong>
                <span>{{ $testimonial->client_title }}</span>
            </article>
        @endforeach
    </div>
</section>
@endif
@endsection
