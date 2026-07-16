@extends('layouts.site', [
    'title' => ($query ? 'Search: '.$query : 'Search') . ' | Quick Legal Corporation',
    'metaDescription' => 'Search services, practice areas, legal insights and public case studies.'
])

@section('content')
<section class="page-hero page-hero-accent">
    <div class="container narrow">
        <p class="eyebrow">Global Search</p>
        <h1>{{ $settings['search_page_title'] ?? 'Find services, guidance, and practice areas' }}</h1>
        <p>{{ $settings['search_page_intro'] ?? 'Search is rate-limited and uses safe Eloquent queries. Results focus on published services first, then categories, insights, and public case studies.' }}</p>
        <form class="search-hero-form" method="GET" action="{{ route('search') }}" role="search">
            <label class="sr-only" for="global-search-page">Search website</label>
            <input id="global-search-page" name="q" value="{{ $query }}" maxlength="80" placeholder="{{ $settings['search_placeholder'] ?? 'Search services, tax, NTN, PSEB, IP...' }}" autocomplete="off">
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="container">
        @if (! $hasSearched)
            <div class="notice-card search-empty">
                <strong>Start with at least 2 characters.</strong>
                <p>Try “NTN”, “tax”, “PSEB”, “trademark”, “company registration”, or “sales tax”.</p>
            </div>
        @elseif ($results->isEmpty())
            <div class="notice-card search-empty">
                <strong>No results found for “{{ $query }}”.</strong>
                <p>Try a shorter keyword or open the services page to browse all published practice areas.</p>
                <a class="btn btn-secondary" href="{{ route('services.index') }}">Browse Services</a>
            </div>
        @else
            <div class="section-head split-head search-summary">
                <div>
                    <p class="eyebrow">Results</p>
                    <h2>{{ $results->count() }} result{{ $results->count() === 1 ? '' : 's' }} for “{{ $query }}”</h2>
                </div>
                <a class="btn btn-secondary" href="{{ route('services.index') }}">Browse All Services</a>
            </div>

            <div class="search-results">
                @foreach ($results as $result)
                    <a class="search-result-card" href="{{ $result['url'] }}">
                        <span class="result-type">{{ $result['type'] }}</span>
                        <div>
                            <strong>{{ $result['title'] }}</strong>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($result['excerpt']), 170) }}</p>
                            <em>{{ $result['label'] }}</em>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
