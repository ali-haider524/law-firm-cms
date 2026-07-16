# Production Checklist

## Before deployment

- Keep `.env` private and never commit it.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and correct `APP_URL`.
- Use a restricted MySQL user for the application database; do not use MySQL `root`.
- Run `php artisan migrate --force` only after taking a database backup.
- Run `php artisan storage:link` for logos, favicon, service images, team photos and blog images.
- Create only trusted admin users. Users must have `is_admin=true` and `is_active=true` to access Filament.
- Use HTTPS and a real SSL certificate.
- Configure mail settings before going live.
- Update phone, WhatsApp, email, logo, favicon, legal pages and footer text from Admin → Site Settings.

## Security included in code

- Filament admin is behind authenticated `/admin` access.
- User access to the admin panel is restricted by `is_admin` and `is_active` flags.
- No custom public administration API is exposed.
- Unknown `/api/*` requests return JSON 404.
- Contact form uses CSRF, validation, rate limiting, honeypot and timing checks.
- Contact leads include private status, priority and internal notes fields.
- Search route is rate-limited and uses Eloquent parameter binding instead of raw SQL.
- Public request hardening blocks long queries, SQL/XSS probe patterns and control characters.
- Security headers are applied globally, with no-cache/no-index on admin, Livewire and API-style routes.
- Public rich text output is sanitized through `App\Support\SafeHtml`.

## Performance before launch

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

Also upload `public/css/lawfirm.css`, `public/js/lawfirm.js`, and the generated `public/build` folder. Enable server-level gzip/Brotli, browser cache headers, HTTPS redirect and backups.

## Must-test routes

- `/`
- `/about`
- `/services`
- `/services/category/{slug}`
- `/services/{slug}`
- `/search?q=tax`
- `/blog`
- `/case-studies`
- `/contact`
- `/privacy-policy`
- `/terms`
- `/disclaimer`
- `/sitemap.xml`
- `/admin`
