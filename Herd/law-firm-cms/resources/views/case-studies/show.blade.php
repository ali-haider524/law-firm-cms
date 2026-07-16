@extends('layouts.site', [
    'title' => $caseStudy->meta_title ?: $caseStudy->title,
    'metaDescription' => $caseStudy->meta_description ?: $caseStudy->summary
])

@section('content')
<section class="page-hero">
    <div class="container narrow">
        <p class="eyebrow">{{ $caseStudy->service?->title ?? 'Case Study' }}</p>
        <h1>{{ $caseStudy->title }}</h1>
        <p>{{ $caseStudy->summary }}</p>
    </div>
</section>

<section class="section">
    <div class="container content-grid">
        <article class="content-card prose">
            @if ($caseStudy->featured_image)
                <img class="detail-image" src="{{ \App\Support\UploadedMedia::url($caseStudy->featured_image) }}" alt="{{ $caseStudy->title }}" loading="lazy" decoding="async" onerror="this.remove();">
            @endif
            @if ($caseStudy->outcome)
                <div class="outcome-box"><strong>Outcome:</strong> {{ $caseStudy->outcome }}</div>
            @endif
            {!! \App\Support\SafeHtml::clean($caseStudy->content ?: '<p>Detailed case study content can be added from the admin panel.</p>') !!}
        </article>
        <aside class="side-card sticky-card">
            <h3>Confidentiality</h3>
            <p>{{ $caseStudy->is_anonymous ? 'This case study is published in anonymized form to protect client confidentiality.' : 'Client name can be shown because disclosure was approved.' }}</p>
            @if (! $caseStudy->is_anonymous && $caseStudy->client_name)
                <p><strong>Client:</strong> {{ $caseStudy->client_name }}</p>
            @endif
            @if ($caseStudy->service)
                <a class="btn btn-primary full" href="{{ route('services.show', $caseStudy->service->slug) }}">Related Service</a>
            @endif
        </aside>
    </div>
</section>
@endsection
