@extends('layouts.site', [
    'title' => ($settings['services_page_title'] ?? 'Services') . ' | ' . ($settings['firm_name'] ?? 'Quick Legal Corporation'),
    'metaDescription' => $settings['services_page_intro'] ?? 'Explore tax, registration, corporate compliance, IP, PSEB, and advisory services.'
])

@section('content')
<section class="page-hero page-hero-accent">
    <div class="container">
        <p class="eyebrow">Practice Areas</p>
        <h1>{{ $settings['services_page_title'] ?? 'Complete Legal, Tax & Corporate Services' }}</h1>
        <p>{{ $settings['services_page_intro'] ?? 'Every published service opens its own detailed CMS-controlled page with process, requirements, FAQs, SEO, and consultation CTA.' }}</p>
        <form class="search-hero-form" method="GET" action="{{ route('search') }}" role="search">
            <label class="sr-only" for="services-search-input">Search services</label>
            <input id="services-search-input" name="q" maxlength="80" placeholder="{{ $settings['search_placeholder'] ?? 'Search services, tax, NTN, PSEB, IP...' }}">
            <button class="btn btn-primary" type="submit">Search Services</button>
        </form>
    </div>
</section>

@if ($featuredServices->isNotEmpty())
<section class="section compact-bottom">
    <div class="container section-head split-head">
        <div>
            <p class="eyebrow">Featured</p>
            <h2>Priority services</h2>
            <p>Important services are highlighted first so visitors can reach detailed service pages quickly.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('contact.create') }}">Request Consultation</a>
    </div>
    <div class="container card-grid">
        @foreach ($featuredServices as $service)
            <a class="service-card spotlight-card" href="{{ route('services.show', $service->slug) }}">
                <span>{{ $service->category?->name ?? 'Service' }}</span>
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->short_description }}</p>
                <strong class="card-link">Open complete details →</strong>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="section light">
    <div class="container service-list">
        @forelse ($categories as $category)
            <div class="service-group" id="{{ $category->slug }}">
                <div class="group-head">
                    <div>
                        <p class="eyebrow">{{ $category->publishedServices->count() }} Published Services</p>
                        <h2>{{ $category->name }}</h2>
                        <p>{{ $category->description }}</p>
                    </div>
                    <a href="{{ route('services.category', $category->slug) }}">View category →</a>
                </div>
                <div class="card-grid">
                    @foreach ($category->publishedServices as $service)
                        <a class="service-card" href="{{ route('services.show', $service->slug) }}">
                            <span>{{ $category->name }}</span>
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->short_description }}</p>
                            <strong class="card-link">Read complete details →</strong>
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="notice-card">No services published yet.</div>
        @endforelse
    </div>
</section>
@endsection
