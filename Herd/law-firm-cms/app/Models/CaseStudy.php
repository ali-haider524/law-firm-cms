<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CaseStudy extends Model
{
    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'client_name',
        'is_anonymous',
        'summary',
        'content',
        'outcome',
        'featured_image',
        'meta_title',
        'meta_description',
        'sort_order',
        'is_featured',
        'status',
        'published_at',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (CaseStudy $caseStudy): void {
            if (blank($caseStudy->slug) && filled($caseStudy->title)) {
                $caseStudy->slug = static::generateUniqueSlug($caseStudy->title, $caseStudy->id);
            }

            if (blank($caseStudy->meta_title) && filled($caseStudy->title)) {
                $caseStudy->meta_title = $caseStudy->title;
            }

            if ($caseStudy->status === 'published' && blank($caseStudy->published_at)) {
                $caseStudy->published_at = now();
            }
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('published_at');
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
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
