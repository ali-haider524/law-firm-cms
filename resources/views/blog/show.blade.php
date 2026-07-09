@extends('layouts.site', [
    'title' => $post->meta_title ?: $post->title,
    'metaDescription' => $post->meta_description ?: $post->excerpt
])

@section('content')
<section class="page-hero">
    <div class="container narrow">
        <p class="eyebrow">{{ $post->category?->name ?? 'Insight' }}</p>
        <h1>{{ $post->title }}</h1>
        @if ($post->published_at)<p>{{ $post->published_at->format('M d, Y') }}</p>@endif
    </div>
</section>

<section class="section">
    <div class="container narrow content-card prose">
        {!! \App\Support\SafeHtml::clean($post->content) !!}
    </div>
</section>
@endsection
