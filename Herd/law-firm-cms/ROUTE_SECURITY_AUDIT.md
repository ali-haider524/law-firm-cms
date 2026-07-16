# Route and Security Review

This project exposes public website routes plus the protected Filament `/admin` panel only.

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
- Admin, Livewire and API-style responses receive no-cache and noindex headers.
- Lead/contact details are managed inside the protected admin panel only.

## API exposure
- There is no public administration API.
- Unknown `/api/*` requests return JSON 404 and are rate-limited.

## Query and form hardening
- Search uses normalized input, length limits, route throttling and Eloquent parameter binding instead of raw SQL.
- Contact submissions use CSRF, FormRequest validation, honeypot field, timing check, link-spam checks, rate limiting and input sanitization.
- Public query strings are length-limited and blocked when they contain control characters, XSS probes, SQL probe patterns, command probes or traversal patterns.

## Content safety
- Rich HTML output from CMS content is passed through `App\Support\SafeHtml::clean()` before rendering.
- Site settings cache is normalized to scalar arrays to avoid broken serialized-object cache crashes.
- File uploads are restricted in Filament forms to image fields for logo, favicon, services, team, case studies and posts.

## Production reminder
Security still depends on production configuration: `APP_DEBUG=false`, HTTPS, restricted DB user, private `.env`, strong admin passwords, and regular backups.
