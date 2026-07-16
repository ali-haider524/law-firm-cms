@extends('layouts.site', [
    'title' => $service->meta_title ?: $service->title,
    'metaDescription' => $service->meta_description ?: $service->short_description
])

@section('content')
<section class="page-hero service-hero">
    <div class="container narrow">
        <p class="eyebrow">{{ $service->category?->name ?? 'Service' }}</p>
        <h1>{{ $service->title }}</h1>
        <p>{{ $service->short_description }}</p>
        <div class="actions center-actions">
            <a class="btn btn-primary" href="{{ route('contact.create', ['service' => $service->title]) }}">Request this service</a>
            <a class="btn btn-secondary" href="{{ route('services.index') }}">All Services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container content-grid">
        <article class="content-card prose">
            @if ($service->featured_image)
                <img class="detail-image" src="{{ \App\Support\UploadedMedia::url($service->featured_image) }}" alt="{{ $service->title }}" loading="lazy" decoding="async" onerror="this.remove();">
            @endif

            <h2>Service Overview</h2>
            {!! \App\Support\SafeHtml::clean($service->content ?: '<p>Detailed service content can be added from the admin panel.</p>') !!}

            @if ($service->requirements)
                <div class="detail-section">
                    <h2>Required Documents & Information</h2>
                    {!! \App\Support\SafeHtml::clean($service->requirements) !!}
                </div>
            @endif

            @if ($service->process_steps)
                <div class="detail-section">
                    <h2>Process & Timeline</h2>
                    {!! \App\Support\SafeHtml::clean($service->process_steps) !!}
                </div>
            @endif

            @if ($service->faqs)
                <div class="detail-section">
                    <h2>Frequently Asked Questions</h2>
                    {!! \App\Support\SafeHtml::clean($service->faqs) !!}
                </div>
            @endif
        </article>
        <aside class="side-card sticky-card">
            <h3>Private Consultation</h3>
            <p>Share your requirements and our team will guide you about documents, process, timeline, and compliance.</p>
            <ul class="check-list">
                <li>Secure form validation</li>
                <li>Private CMS lead inbox</li>
                <li>Admin status tracking</li>
                <li>Internal notes for follow-up</li>
            </ul>
            @if ($service->confidentiality_note)
                <div class="confidential-box">{{ $service->confidentiality_note }}</div>
            @endif
            <a class="btn btn-primary full" href="{{ route('contact.create', ['service' => $service->title]) }}">Get a Quote</a>
        </aside>
    </div>
</section>

@if ($caseStudies->isNotEmpty())
<section class="section light">
    <div class="container section-head">
        <p class="eyebrow">Success Highlights</p>
        <h2>Related case studies</h2>
    </div>
    <div class="container card-grid">
        @foreach ($caseStudies as $caseStudy)
            <a class="service-card" href="{{ route('case-studies.show', $caseStudy->slug) }}">
                <span>{{ $caseStudy->is_anonymous ? 'Anonymous client' : $caseStudy->client_name }}</span>
                <h3>{{ $caseStudy->title }}</h3>
                <p>{{ $caseStudy->summary }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

@if ($relatedServices->isNotEmpty())
<section class="section light">
    <div class="container section-head">
        <p class="eyebrow">Related</p>
        <h2>Related services</h2>
    </div>
    <div class="container card-grid">
        @foreach ($relatedServices as $related)
            <a class="service-card" href="{{ route('services.show', $related->slug) }}">
                <span>{{ $related->category?->name ?? 'Service' }}</span>
                <h3>{{ $related->title }}</h3>
                <p>{{ $related->short_description }}</p>
                <strong class="card-link">Read details →</strong>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
