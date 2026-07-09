{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    <url><loc>{{ route('about') }}</loc></url>
    <url><loc>{{ route('services.index') }}</loc></url>
    <url><loc>{{ route('case-studies.index') }}</loc></url>
    <url><loc>{{ route('blog.index') }}</loc></url>
    <url><loc>{{ route('contact.create') }}</loc></url>
    <url><loc>{{ route('privacy') }}</loc></url>
    <url><loc>{{ route('terms') }}</loc></url>
    <url><loc>{{ route('disclaimer') }}</loc></url>
    @foreach ($categories as $category)
        <url>
            <loc>{{ route('services.category', $category->slug) }}</loc>
            <lastmod>{{ optional($category->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach
    @foreach ($services as $service)
        <url>
            <loc>{{ route('services.show', $service->slug) }}</loc>
            <lastmod>{{ optional($service->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach
    @foreach ($caseStudies as $caseStudy)
        <url>
            <loc>{{ route('case-studies.show', $caseStudy->slug) }}</loc>
            <lastmod>{{ optional($caseStudy->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach
    @foreach ($posts as $post)
        <url>
            <loc>{{ route('blog.show', $post->slug) }}</loc>
            <lastmod>{{ optional($post->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach
</urlset>
