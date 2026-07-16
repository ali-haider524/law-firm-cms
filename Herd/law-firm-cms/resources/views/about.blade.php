@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.site', [
    'title' => 'About the Firm | ' . ($settings['firm_name'] ?? 'Quick Legal Corporation'),
    'metaDescription' => 'Learn about the firm, experience, team, achievements, and professional legal support areas.'
])

@section('content')
<section class="page-hero">
    <div class="container narrow">
        <p class="eyebrow">{{ $settings['about_eyebrow'] ?? 'About the Firm' }}</p>
        <h1>{{ $settings['about_title'] ?? 'Practical legal, tax, and corporate advisory with a compliance-first approach.' }}</h1>
        <p>{{ $settings['about_intro'] ?? 'The website content is CMS-managed so the firm can update its profile, achievements, team, services, blogs, and consultation leads without developer dependency.' }}</p>
    </div>
</section>

@if ($achievements->isNotEmpty())
<section class="section compact-bottom">
    <div class="container stats-grid flat-stats">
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
    <div class="container content-card prose narrow">
        <h2>{{ $settings['about_content_heading'] ?? 'Our Advisory Philosophy' }}</h2>
        {!! \App\Support\SafeHtml::clean($settings['about_content'] ?? '<p>We focus on clarity, process discipline, documentation quality, and long-term compliance. Whether the matter relates to registration, tax, corporate documentation, PSEB, intellectual property, or business advisory, the aim is to guide clients through a structured and professional process.</p><p>For confidentiality, public case studies should be published in anonymized form unless the client has approved disclosure.</p>') !!}
    </div>
</section>

@if ($teamMembers->isNotEmpty())
<section class="section light">
    <div class="container section-head">
        <p class="eyebrow">Team</p>
        <h2>People behind the firm</h2>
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
                <p>{{ $member->bio }}</p>
            </article>
        @endforeach
    </div>
</section>
@endif
@endsection
