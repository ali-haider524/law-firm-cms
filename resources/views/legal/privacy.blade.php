@extends('layouts.site', [
    'title' => 'Privacy Policy',
    'metaDescription' => 'Privacy policy for consultation inquiries and website data handling.'
])

@section('content')
<section class="page-hero narrow">
    <div class="container narrow">
        <p class="eyebrow">Privacy</p>
        <h1>Privacy Policy</h1>
        <p>This page explains how consultation inquiries and basic website information are handled.</p>
    </div>
</section>
<section class="section">
    <div class="container narrow content-card prose">
        <h2>Information collected</h2>
        <p>The website may collect your name, phone, email, service interest and message when you submit the contact form. Basic technical data such as IP address, user agent and referrer may be stored to protect the form from spam and misuse.</p>
        <h2>How information is used</h2>
        <p>Submitted information is used only to respond to consultation requests, manage follow-up, and maintain internal records inside the secure admin CMS.</p>
        <h2>Confidential documents</h2>
        <p>Do not submit highly sensitive documents through the public form. The firm should request sensitive documents through a secure channel after initial consultation.</p>
        <h2>Access control</h2>
        <p>Contact messages are available only to authorized admin users. Admin pages are not cached and are protected by login authentication.</p>
    </div>
</section>
@endsection
