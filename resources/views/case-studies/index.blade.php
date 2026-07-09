@extends('layouts.site', [
    'title' => 'Case Studies | Law Firm CMS',
    'metaDescription' => 'Browse public anonymized case studies and success highlights.'
])

@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Case Studies</p>
        <h1>Confidential success highlights</h1>
        <p>Case studies are CMS-controlled and can be published as anonymized matters to protect client confidentiality.</p>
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
