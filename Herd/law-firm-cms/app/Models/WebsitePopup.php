<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WebsitePopup extends Model
{
    protected $fillable = [
        'internal_name',
        'content_type',
        'badge_text',
        'title',
        'message',
        'image',
        'image_fit',
        'popup_size',
        'cta_label',
        'cta_url',
        'cta_new_tab',
        'secondary_label',
        'secondary_url',
        'theme',
        'position',
        'overlay_style',
        'display_scope',
        'frequency',
        'delay_seconds',
        'starts_at',
        'ends_at',
        'is_dismissible',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'cta_new_tab' => 'boolean',
        'delay_seconds' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_dismissible' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (WebsitePopup $popup): void {
            $popup->internal_name = trim((string) $popup->internal_name);
            $popup->content_type = array_key_exists((string) $popup->content_type, static::contentTypeOptions())
                ? (string) $popup->content_type
                : 'image_text';
            $popup->badge_text = static::nullableTrim($popup->badge_text);
            $popup->title = static::nullableTrim($popup->title);
            $popup->message = static::nullableTrim($popup->message);
            $popup->image_fit = array_key_exists((string) $popup->image_fit, static::imageFitOptions())
                ? (string) $popup->image_fit
                : 'full';
            $popup->popup_size = array_key_exists((string) $popup->popup_size, static::sizeOptions())
                ? (string) $popup->popup_size
                : 'medium';
            $popup->cta_label = static::nullableTrim($popup->cta_label);
            $popup->cta_url = static::sanitizeLink($popup->cta_url);
            $popup->secondary_label = static::nullableTrim($popup->secondary_label);
            $popup->secondary_url = static::sanitizeLink($popup->secondary_url);
            $popup->theme = array_key_exists((string) $popup->theme, static::themeOptions()) ? (string) $popup->theme : 'navy_gold';
            $popup->position = array_key_exists((string) $popup->position, static::positionOptions()) ? (string) $popup->position : 'center';
            $popup->overlay_style = array_key_exists((string) $popup->overlay_style, static::overlayOptions()) ? (string) $popup->overlay_style : 'none';
            $popup->display_scope = array_key_exists((string) $popup->display_scope, static::scopeOptions()) ? (string) $popup->display_scope : 'home';
            $popup->frequency = array_key_exists((string) $popup->frequency, static::frequencyOptions()) ? (string) $popup->frequency : 'once_per_session';
            $popup->delay_seconds = min(max((int) $popup->delay_seconds, 0), 30);

            // The database keeps these columns non-null for backwards compatibility.
            // Image-only popups use accessible fallback text without rendering it visually.
            if ($popup->content_type === 'image_only') {
                $popup->title ??= $popup->internal_name;
                $popup->message ??= '';
            } else {
                $popup->title ??= $popup->internal_name;
                $popup->message ??= '';
            }

            if (! $popup->is_dismissible && blank($popup->cta_url) && blank($popup->secondary_url)) {
                $popup->is_dismissible = true;
            }
        });
    }

    public function scopeCurrentlyVisible(Builder $query, bool $isHomePage): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->where(function (Builder $query) use ($isHomePage): void {
                $query->where('display_scope', 'all_pages');

                if ($isHomePage) {
                    $query->orWhere('display_scope', 'home');
                }
            })
            ->orderBy('sort_order')
            ->latest('id');
    }

    public function resolvedCtaUrl(): ?string
    {
        return static::sanitizeLink($this->cta_url);
    }

    public function resolvedSecondaryUrl(): ?string
    {
        return static::sanitizeLink($this->secondary_url);
    }

    public static function contentTypeOptions(): array
    {
        return [
            'image_text' => 'Image with Text — promotional card',
            'image_only' => 'Image Only — complete poster / advertisement',
            'text_only' => 'Text Only — announcement without an image',
        ];
    }

    public static function imageFitOptions(): array
    {
        return [
            'full' => 'Show Full Image — no cropping (recommended)',
            'contain' => 'Fit Inside — full image with breathing space',
            'cover' => 'Cover Area — crop image to fill the media area',
        ];
    }

    public static function sizeOptions(): array
    {
        return [
            'small' => 'Small — compact notification',
            'medium' => 'Medium — standard popup card',
            'large' => 'Large — promotional announcement',
            'image_auto' => 'Responsive Image Size — best for full posters',
        ];
    }

    public static function themeOptions(): array
    {
        return [
            'navy_gold' => 'Navy & Gold — Professional Update',
            'urgent_red' => 'Red — Urgent / Deadline Notice',
            'info_blue' => 'Blue — Information Update',
            'success_green' => 'Green — Success / New Service',
            'light' => 'Light — General Announcement',
        ];
    }

    public static function positionOptions(): array
    {
        return [
            'center' => 'Exact Center',
            'top_right' => 'Top-Right Notification',
            'bottom_right' => 'Bottom-Right Notification',
            'top_banner' => 'Top Announcement Banner',
            'bottom_banner' => 'Bottom Announcement Banner',
        ];
    }

    public static function overlayOptions(): array
    {
        return [
            'none' => 'No Overlay — Website Stays Fully Visible',
            'soft' => 'Soft Dim — Light Background Focus',
            'modal' => 'Strong Modal — Full Attention',
        ];
    }

    public static function scopeOptions(): array
    {
        return [
            'home' => 'Homepage only',
            'all_pages' => 'All public pages',
        ];
    }

    public static function frequencyOptions(): array
    {
        return [
            'once_per_session' => 'Once per browser session',
            'once_per_day' => 'Once per day',
            'every_visit' => 'Every page visit',
        ];
    }

    private static function nullableTrim(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }

    private static function sanitizeLink(mixed $value): ?string
    {
        $value = static::nullableTrim($value);

        if ($value === null) {
            return null;
        }

        if (Str::startsWith($value, ['/', '#'])) {
            return $value;
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

        if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
            return $value;
        }

        return null;
    }
}
