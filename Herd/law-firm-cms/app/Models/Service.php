<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_category_id',
        'title',
        'slug',
        'short_description',
        'content',
        'requirements',
        'process_steps',
        'faqs',
        'confidentiality_note',
        'featured_image',
        'icon',
        'meta_title',
        'meta_description',
        'sort_order',
        'is_featured',
        'status',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('public.nav.services'));
        static::deleted(fn () => Cache::forget('public.nav.services'));

        static::saving(function (Service $service): void {
            if (blank($service->slug) && filled($service->title)) {
                $service->slug = static::generateUniqueSlug($service->title, $service->id);
            }

            if (blank($service->meta_title) && filled($service->title)) {
                $service->meta_title = $service->title;
            }

            if ($service->status === 'published' && blank($service->published_at)) {
                $service->published_at = now();
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('title')
            ->whereNotNull('slug')
            ->where('status', 'published')
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
