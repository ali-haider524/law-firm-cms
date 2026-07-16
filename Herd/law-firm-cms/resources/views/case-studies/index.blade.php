@extends('layouts.site', [
    'title' => ($settings['case_page_title'] ?? 'Case Studies') . ' | ' . ($settings['firm_name'] ?? 'Quick Legal Corporation'),
    'metaDescription' => $settings['case_page_intro'] ?? 'Browse public anonymized case studies and success highlights.'
])

@section('content')
<section class="page-hero page-hero-accent">
    <div class="container">
        <p class="eyebrow">Case Studies</p>
        <h1>{{ $settings['case_page_title'] ?? 'Confidential Success Highlights' }}</h1>
        <p>{{ $settings['case_page_intro'] ?? 'Case studies are CMS-controlled and can be published as anonymized matters to protect client confidentiality.' }}</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid">
        @forelse ($caseStudies as $caseStudy)
            <a class="service-card" href="{{ route('case-studies.show', $caseStudy->slug) }}">
                <span>{{ $caseStudy->service?->title ?? 'Case Study' }}</span>
                <h3>{{ $caseStudy->title }}</h3>
                <p>{{ $caseStudy->summary }}</p>
                @if ($caseStudy->outcome)<strong class="card-link">{{ $caseStudy->outcome }} →</strong>@endif
            </a>
        @empty
            <div class="notice-card">No case studies published yet.</div>
        @endforelse
    </div>
    <div class="container pagination-wrap">{{ $caseStudies->links() }}</div>
</section>
@endsection
