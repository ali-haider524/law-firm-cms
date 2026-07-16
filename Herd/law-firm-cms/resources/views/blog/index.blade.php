@extends('layouts.site', [
    'title' => ($settings['blog_page_title'] ?? 'Legal Insights') . ' | ' . ($settings['firm_name'] ?? 'Quick Legal Corporation'),
    'metaDescription' => $settings['blog_page_intro'] ?? 'Read legal, tax, compliance, and corporate advisory updates.'
])

@section('content')
<section class="page-hero page-hero-accent">
    <div class="container">
        <p class="eyebrow">Insights</p>
        <h1>{{ $settings['blog_page_title'] ?? 'Legal, Tax and Corporate Updates' }}</h1>
        <p>{{ $settings['blog_page_intro'] ?? 'Admin-controlled articles help visitors understand registration, tax, compliance, IP and business documentation matters.' }}</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid">
        @forelse ($posts as $post)
            <a class="service-card" href="{{ route('blog.show', $post->slug) }}">
                <span>{{ $post->category?->name ?? 'Insight' }}</span>
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->excerpt }}</p>
                <strong class="card-link">Read insight →</strong>
            </a>
        @empty
            <div class="notice-card">No posts published yet.</div>
        @endforelse
    </div>
    <div class="container pagination-wrap">{{ $posts->links() }}</div>
</section>
@endsection
