<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WebsitePopup extends Model
{
    protected $fillable = [
        'internal_name',
        'badge_text',
        'title',
        'message',
        'image',
        'cta_label',
        'cta_url',
        'cta_new_tab',
        'secondary_label',
        'secondary_url',
        'theme',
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
            $popup->badge_text = static::nullableTrim($popup->badge_text);
            $popup->title = trim((string) $popup->title);
            $popup->message = trim((string) $popup->message);
            $popup->cta_label = static::nullableTrim($popup->cta_label);
            $popup->cta_url = static::sanitizeLink($popup->cta_url);
            $popup->secondary_label = static::nullableTrim($popup->secondary_label);
            $popup->secondary_url = static::sanitizeLink($popup->secondary_url);
            $popup->theme = array_key_exists((string) $popup->theme, static::themeOptions()) ? (string) $popup->theme : 'navy_gold';
            $popup->display_scope = array_key_exists((string) $popup->display_scope, static::scopeOptions()) ? (string) $popup->display_scope : 'home';
            $popup->frequency = array_key_exists((string) $popup->frequency, static::frequencyOptions()) ? (string) $popup->frequency : 'once_per_session';
            $popup->delay_seconds = min(max((int) $popup->delay_seconds, 0), 30);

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
