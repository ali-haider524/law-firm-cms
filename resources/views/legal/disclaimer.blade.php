@extends('layouts.site', [
    'title' => 'Disclaimer',
    'metaDescription' => 'Legal and professional disclaimer for website information.'
])

@section('content')
<section class="page-hero narrow">
    <div class="container narrow">
        <p class="eyebrow">Disclaimer</p>
        <h1>Professional Disclaimer</h1>
        <p>This website provides general information and service descriptions.</p>
    </div>
</section>
<section class="section">
    <div class="container narrow content-card prose">
        <h2>Not legal advice by itself</h2>
        <p>Information on this website is general in nature and should not be treated as complete legal, tax or regulatory advice for a specific matter.</p>
        <h2>Professional review required</h2>
        <p>Each matter depends on facts, documents, timelines and applicable authority requirements. Formal advice should be provided after professional review.</p>
        <h2>Confidentiality</h2>
        <p>Publicly visible case studies and success highlights should be anonymized unless the client has approved disclosure.</p>
    </div>
</section>
@endsection
