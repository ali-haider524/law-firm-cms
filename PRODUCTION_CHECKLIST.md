# Production Checklist

## Before deployment

- Keep `.env` private and never commit it.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and correct `APP_URL`.
- Use a restricted MySQL user for the application database.
- Run `php artisan migrate --force` only after taking a database backup.
- Run `php artisan storage:link` for logos, favicon, service images, team photos and blog images.
- Create only trusted admin users. Users must have `is_admin=true` and `is_active=true` to access Filament.
- Use HTTPS and a real SSL certificate.
- Configure mail settings before going live.
- Add real privacy policy, terms and disclaimer content through Admin → Site Settings.

## Security already included

- Filament admin is behind authenticated `/admin` access.
- User access to admin panel is restricted by `is_admin` and `is_active` flags.
- No custom public administration API is exposed.
- Unknown `/api/*` requests return JSON 404.
- Contact form uses CSRF, validation, rate limiting, honeypot and timing checks.
- Search route is rate limited and uses Eloquent parameter binding instead of raw SQL.
- Public request hardening blocks overly long query strings and invalid control characters.
- Security headers are applied globally, with no-cache/no-index on admin, Livewire and API-style routes.
- Public rich text output is sanitized through `App\Support\SafeHtml`.

## After deployment

- Run `php artisan optimize:clear` once after uploading.
- Run `php artisan config:cache` and `php artisan route:cache` only after final `.env` values are correct.
- Confirm these URLs work:
  - `/`
  - `/about`
  - `/services`
  - `/search?q=tax`
  - `/blog`
  - `/case-studies`
  - `/contact`
  - `/privacy-policy`
  - `/terms`
  - `/disclaimer`
  - `/sitemap.xml`
  - `/admin`
