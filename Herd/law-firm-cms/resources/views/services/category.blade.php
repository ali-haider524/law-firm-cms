@extends('layouts.site', [
    'title' => $category->name . ' | Services',
    'metaDescription' => $category->description ?: 'Explore service category details.'
])

@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Service Category</p>
        <h1>{{ $category->name }}</h1>
        <p>{{ $category->description }}</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid">
        @forelse ($category->publishedServices as $service)
            <a class="service-card" href="{{ route('services.show', $service->slug) }}">
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->short_description }}</p>
                <strong class="card-link">Open service page →</strong>
            </a>
        @empty
            <div class="notice-card">No published services in this category yet.</div>
        @endforelse
    </div>
</section>
@endsection
