@extends('layouts.site', [
    'title' => $settings['terms_title'] ?? 'Terms of Use',
    'metaDescription' => $settings['terms_intro'] ?? 'Terms of use for the law firm CMS website.'
])

@section('content')
<section class="page-hero narrow page-hero-accent">
    <div class="container narrow">
        <p class="eyebrow">Terms</p>
        <h1>{{ $settings['terms_title'] ?? 'Terms of Use' }}</h1>
        <p>{{ $settings['terms_intro'] ?? 'Use of this website is subject to the following general terms.' }}</p>
    </div>
</section>
<section class="section">
    <div class="container narrow content-card prose">
        {!! \App\Support\SafeHtml::clean($settings['terms_content'] ?? '<h2>General information</h2><p>Website content is provided for general guidance about legal, tax, registration, compliance and advisory services.</p><h2>No automatic engagement</h2><p>Submitting a form does not automatically create a client relationship. The firm will review the inquiry and respond with appropriate next steps.</p><h2>Accuracy of information</h2><p>Visitors should provide accurate information when requesting consultation. The firm may request additional details before giving formal guidance.</p><h2>Website changes</h2><p>The firm may update website content, service pages, policies and contact information through the admin CMS at any time.</p>') !!}
    </div>
</section>
@endsection
