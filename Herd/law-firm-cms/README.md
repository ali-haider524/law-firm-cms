# Quick Legal Corporation CMS

Production-oriented Laravel + Filament CMS for a Pakistani corporate legal services firm covering tax, NTN, SECP, PSEB, IP, accounting, blogs, team profile, testimonials, achievements, global search, case studies and confidential contact leads.

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan optimize:clear
```

For Laravel Herd, open:

```text
http://law-firm-cms.test
http://law-firm-cms.test/admin
```

## Existing local project update steps

After replacing files with this updated version, run:

```bash
composer install
php artisan optimize:clear
php artisan cache:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
```

If `storage:link` already exists, ignore that message.

## Admin modules included

- Site Settings: logo, favicon, firm name, theme preset, fonts, homepage copy, services page copy, legal page content and CTA/footer text
- Service Categories
- Services with full detail pages, requirements, process/timeline, FAQs and SEO
- Team Members
- Achievements
- Testimonials
- Contact Messages / Confidential Leads with status, priority and internal notes
- Blog Categories
- Blog Posts
- Case Studies

## Public routes

```text
/
/about
/services
/services/category/{slug}
/services/{slug}
/search?q=tax
/case-studies
/blog
/contact
/privacy-policy
/terms
/disclaimer
/sitemap.xml
/admin
```

## Security notes

- Filament admin requires login and user flags `is_admin=true` and `is_active=true`.
- Unknown `/api/*` routes return JSON 404; no public admin API is exposed.
- Contact form uses CSRF, rate limiting, honeypot, form timing, validation and input sanitization.
- Search is rate limited and uses Eloquent query binding; no raw SQL search is used.
- Security headers and public request hardening middleware are enabled.
- Public rich text is sanitized using `App\Support\SafeHtml`.


## Frontend assets

The public website now loads styling in two safe ways:

1. `public/css/lawfirm.css` as a stable fallback, so local Herd pages stay styled even when Vite is not running.
2. `@vite(['resources/css/app.css', 'resources/js/app.js'])` for development HMR and production builds.

For local development, either run:

```bash
npm run dev
```

or just use the bundled fallback CSS. Before deployment, run:

```bash
npm install
npm run build
```

and upload `public/build`, `public/css`, and `public/js` with the project.

## Route-cache safe

Public API fallback and 404 fallback routes use controller classes instead of route closures, so `php artisan route:cache` is safe for production deployment.

## Important

- Do not commit `.env`.
- Use a restricted database user locally and in production instead of MySQL `root`.
- Public service URLs use slugs, for example `/services/ntn-registration`.
- Admin edit URLs use numeric record IDs for stability.
