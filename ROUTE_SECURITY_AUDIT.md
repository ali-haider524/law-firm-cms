# Route and Security Review

This project exposes only public website routes plus the Filament `/admin` panel.

## Public routes
- `/` homepage
- `/about`
- `/services`
- `/services/category/{slug}`
- `/services/{slug}`
- `/case-studies`
- `/case-studies/{slug}`
- `/blog`
- `/blog/{slug}`
- `/contact` GET/POST
- `/search`
- `/privacy-policy`
- `/terms`
- `/disclaimer`
- `/sitemap.xml`

All `{slug}` values are constrained to `a-z`, `0-9`, and dashes by `Route::pattern('slug', '[a-z0-9-]+')`.

## Admin protection
- Administration is available only at `/admin` through Filament authentication.
- `App\Models\User::canAccessPanel()` requires both `is_admin = true` and `is_active = true`.
- Admin/Livewire/API responses receive no-cache and noindex headers.

## API exposure
- There is no public administration API.
- Unknown `/api/*` requests return JSON 404 and are rate limited.

## Query and form hardening
- Search uses Eloquent parameter binding, normalized queries, a length limit, and rate limiting.
- Contact submissions use FormRequest validation, honeypot field, timing check, link-spam checks, and rate limiting.
- Public query strings are length-limited and blocked when they contain common SQL/XSS probe patterns.

## Content safety
- Rich HTML output from CMS content is passed through `App\Support\SafeHtml::clean()` before rendering.
- Site settings cache is normalized to scalar arrays to avoid broken serialized-object cache crashes.

This file is a developer checklist and can be kept in the repository for future security reviews.
