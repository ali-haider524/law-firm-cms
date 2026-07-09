@extends('layouts.site', [
    'title' => 'Services | Law Firm CMS',
    'metaDescription' => 'Explore tax, registration, corporate compliance, IP, PSEB, and advisory services.'
])

@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Practice Areas</p>
        <h1>Complete Services</h1>
        <p>Every published service below opens its own detailed CMS-controlled page with process, requirements, FAQs, SEO, and consultation CTA.</p>
    </div>
</section>

@if ($featuredServices->isNotEmpty())
<section class="section compact-bottom">
    <div class="container section-head">
        <p class="eyebrow">Featured</p>
        <h2>Priority services</h2>
    </div>
    <div class="container card-grid">
        @foreach ($featuredServices as $service)
            <a class="service-card" href="{{ route('services.show', $service->slug) }}">
                <span>{{ $service->category?->name ?? 'Service' }}</span>
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->short_description }}</p>
                <strong class="card-link">Open details →</strong>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="section">
    <div class="container service-list">
        @forelse ($categories as $category)
            <div class="service-group" id="{{ $category->slug }}">
                <div class="group-head">
                    <div>
                        <h2>{{ $category->name }}</h2>
                        <p>{{ $category->description }}</p>
                    </div>
                    <a href="{{ route('services.category', $category->slug) }}">View category →</a>
                </div>
                <div class="card-grid">
                    @foreach ($category->publishedServices as $service)
                        <a class="service-card" href="{{ route('services.show', $service->slug) }}">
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
