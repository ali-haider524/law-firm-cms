@php
    $popupPrimaryUrl = $activePopup->resolvedCtaUrl();
    $popupSecondaryUrl = $activePopup->resolvedSecondaryUrl();
    $popupImageUrl = \App\Support\UploadedMedia::url($activePopup->image);
    $popupImageFallbackUrl = \App\Support\UploadedMedia::fallbackUrl($activePopup->image);
    $popupContentType = array_key_exists((string) $activePopup->content_type, \App\Models\WebsitePopup::contentTypeOptions())
        ? (string) $activePopup->content_type
        : 'image_text';
    $popupImageFit = array_key_exists((string) $activePopup->image_fit, \App\Models\WebsitePopup::imageFitOptions())
        ? (string) $activePopup->image_fit
        : 'full';
    $popupSize = array_key_exists((string) $activePopup->popup_size, \App\Models\WebsitePopup::sizeOptions())
        ? (string) $activePopup->popup_size
        : 'medium';
    $popupPosition = array_key_exists((string) $activePopup->position, \App\Models\WebsitePopup::positionOptions())
        ? (string) $activePopup->position
        : 'center';
    $showPopupImage = $popupContentType !== 'text_only' && filled($popupImageUrl);
    $showPopupText = $popupContentType !== 'image_only';
@endphp

@if ($popupContentType !== 'image_only' || $showPopupImage)
<div
    class="site-popup is-visible site-popup--{{ $activePopup->theme }} site-popup--content-{{ $popupContentType }} site-popup--image-{{ $popupImageFit }} site-popup--size-{{ $popupSize }} site-popup--position-{{ $popupPosition }} site-popup--overlay-{{ $activePopup->overlay_style ?? 'none' }}"
    data-site-popup
    data-popup-id="{{ $activePopup->id }}"
    data-popup-version="{{ optional($activePopup->updated_at)->timestamp ?? $activePopup->id }}"
    data-popup-frequency="{{ $activePopup->frequency }}"
    data-popup-delay="{{ $activePopup->delay_seconds }}"
    data-popup-dismissible="{{ $activePopup->is_dismissible ? '1' : '0' }}"
    data-popup-overlay="{{ $activePopup->overlay_style ?? 'none' }}"
    data-popup-position="{{ $popupPosition }}"
    data-popup-image-required="{{ $popupContentType === 'image_only' ? '1' : '0' }}"
    style="--popup-delay-ms: {{ max(0, min(30, (int) $activePopup->delay_seconds)) * 1000 }}ms"
>
    <div class="site-popup__backdrop" @if ($activePopup->is_dismissible) data-popup-dismiss @endif></div>
    <section
        class="site-popup__dialog"
        style="opacity: 1; visibility: visible;"
        role="dialog"
        aria-modal="{{ ($activePopup->overlay_style ?? 'none') === 'modal' ? 'true' : 'false' }}"
        @if ($showPopupText)
            aria-labelledby="website-popup-title-{{ $activePopup->id }}"
            aria-describedby="website-popup-message-{{ $activePopup->id }}"
        @else
            aria-label="{{ $activePopup->title ?: $activePopup->internal_name }}"
        @endif
    >
        @if ($activePopup->is_dismissible)
            <button class="site-popup__close" type="button" data-popup-dismiss aria-label="Close announcement">×</button>
        @endif

        @if ($showPopupImage)
            <div class="site-popup__media" data-popup-media>
                @if ($popupContentType === 'image_only' && $popupPrimaryUrl)
                    <a
                        class="site-popup__image-link"
                        href="{{ $popupPrimaryUrl }}"
                        data-popup-action
                        aria-label="{{ $activePopup->cta_label ?: $activePopup->title ?: 'Open announcement' }}"
                        @if ($activePopup->cta_new_tab) target="_blank" rel="noopener noreferrer" @endif
                    >
                        <img
                            src="{{ $popupImageUrl }}"
                            @if ($popupImageFallbackUrl && $popupImageFallbackUrl !== $popupImageUrl) data-popup-fallback-src="{{ $popupImageFallbackUrl }}" @endif
                            alt="{{ $activePopup->title ?: $activePopup->internal_name }}"
                            loading="eager"
                            decoding="async"
                            data-popup-image
                        >
                    </a>
                @else
                    <img
                        src="{{ $popupImageUrl }}"
                        @if ($popupImageFallbackUrl && $popupImageFallbackUrl !== $popupImageUrl) data-popup-fallback-src="{{ $popupImageFallbackUrl }}" @endif
                        alt="{{ $activePopup->title ?: $activePopup->internal_name }}"
                        loading="eager"
                        decoding="async"
                        data-popup-image
                    >
                @endif
            </div>
        @endif

        @if ($showPopupText)
            <div class="site-popup__content">
                @if ($activePopup->badge_text)
                    <span class="site-popup__badge">{{ $activePopup->badge_text }}</span>
                @endif
                <h2 id="website-popup-title-{{ $activePopup->id }}">{{ $activePopup->title }}</h2>
                <div id="website-popup-message-{{ $activePopup->id }}" class="site-popup__message">{!! nl2br(e($activePopup->message)) !!}</div>

                @if ($popupPrimaryUrl || $popupSecondaryUrl)
                    <div class="site-popup__actions">
                        @if ($popupPrimaryUrl)
                            <a
                                class="site-popup__button site-popup__button--primary"
                                href="{{ $popupPrimaryUrl }}"
                                data-popup-action
                                @if ($activePopup->cta_new_tab) target="_blank" rel="noopener noreferrer" @endif
                            >{{ $activePopup->cta_label ?: 'Learn More' }}</a>
                        @endif
                        @if ($popupSecondaryUrl)
                            <a class="site-popup__button site-popup__button--secondary" href="{{ $popupSecondaryUrl }}" data-popup-action>{{ $activePopup->secondary_label ?: 'Contact Us' }}</a>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <div class="site-popup__image-fallback" data-popup-image-fallback hidden>
            <strong>{{ $activePopup->title ?: 'Website announcement' }}</strong>
            <span>The announcement image could not be loaded. Please refresh the page or try again later.</span>
        </div>
    </section>
</div>
@endif
