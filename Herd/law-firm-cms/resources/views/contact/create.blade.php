@extends('layouts.site', [
    'title' => 'Contact | Request Consultation',
    'metaDescription' => 'Request consultation for legal, tax, registration, compliance, and advisory services.'
])

@php
    $cleanWhatsapp = \App\Models\SiteSetting::whatsappNumber($siteSettings['whatsapp'] ?? '');
@endphp

@section('content')
<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Consultation</p>
        <h1>{{ $siteSettings['contact_page_title'] ?? 'Request a Quote' }}</h1>
        <p>{{ $siteSettings['contact_page_intro'] ?? 'Your inquiry is validated, rate-limited, and saved inside the confidential Filament admin lead inbox.' }}</p>
    </div>
</section>

<section class="section">
    <div class="container content-grid">
        <form class="form-card" method="POST" action="{{ route('contact.store') }}" novalidate>
            @csrf
            <input type="text" name="company_website" tabindex="-1" autocomplete="off" class="hp-field" aria-hidden="true">
            <input type="hidden" name="form_started_at" value="{{ time() }}">

            @if (session('status'))
                <div class="success-alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="error-alert">Please review the highlighted fields below.</div>
            @endif

            <div class="form-row">
                <label>Name
                    <input name="name" value="{{ old('name') }}" required maxlength="120">
                    @error('name')<small>{{ $message }}</small>@enderror
                </label>
                <label>Phone / WhatsApp
                    <input name="phone" value="{{ old('phone') }}" maxlength="60">
                    @error('phone')<small>{{ $message }}</small>@enderror
                </label>
            </div>

            <div class="form-row">
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" maxlength="160">
                    @error('email')<small>{{ $message }}</small>@enderror
                </label>
                <label>Service Interest
                    <select name="service_interest">
                        <option value="">Select service</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->title }}" @selected(old('service_interest', request('service')) === $service->title)>{{ $service->title }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label>Subject
                <input name="subject" value="{{ old('subject') }}" maxlength="160">
            </label>
            <label>Message
                <textarea name="message" rows="6" required maxlength="3000">{{ old('message') }}</textarea>
                @error('message')<small>{{ $message }}</small>@enderror
            </label>
            <label class="consent-row">
                <input type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent')) required>
                <span>I confirm that the information submitted is for consultation purposes and may be reviewed by the firm’s authorized admin team.</span>
            </label>
            @error('privacy_consent')<small>{{ $message }}</small>@enderror
            <button class="btn btn-primary" type="submit">Send Secure Request</button>
        </form>

        <aside class="side-card sticky-card">
            <h3>{{ $siteSettings['contact_sidebar_title'] ?? 'What happens next?' }}</h3>
            <p>{{ $siteSettings['contact_sidebar_text'] ?? 'The lead appears in the admin panel as a confidential message. The team can track it as new, contacted, or closed and keep private internal notes.' }}</p>
            <ul class="check-list">
                <li>Document guidance</li>
                <li>Estimated process timeline</li>
                <li>Compliance requirements</li>
                <li>Professional consultation</li>
            </ul>
            <div class="confidential-box">Avoid submitting highly sensitive documents through this public form. The team should request documents through a secure channel after initial contact.</div>
            <div class="contact-actions">
                @if ($cleanWhatsapp)
                    <a class="btn btn-primary" href="https://wa.me/{{ $cleanWhatsapp }}" target="_blank" rel="noopener">Start WhatsApp Chat</a>
                @endif
                <a class="btn btn-secondary" href="mailto:{{ $siteSettings['email'] ?? 'info@example.com' }}">Email the Team</a>
            </div>
        </aside>
    </div>
</section>
@endsection
