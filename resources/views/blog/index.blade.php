@extends('layouts.site', [
    'title' => 'Legal Insights | Law Firm CMS',
    'metaDescription' => 'Read legal, tax, compliance, and corporate advisory updates.'
])

@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Insights</p>
        <h1>Legal and Corporate Updates</h1>
        <p>Blogs and posts are fully CMS controlled.</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid">
        @forelse ($posts as $post)
            <a class="service-card" href="{{ route('blog.show', $post->slug) }}">
                <span>{{ $post->category?->name ?? 'Insight' }}</span>
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->excerpt }}</p>
            </a>
        @empty
            <div class="notice-card">No posts published yet.</div>
        @endforelse
    </div>
    <div class="container pagination-wrap">{{ $posts->links() }}</div>
</section>
@endsection
