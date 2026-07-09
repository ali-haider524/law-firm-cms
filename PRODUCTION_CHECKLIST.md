# Production Checklist - Law Firm CMS

## Before launch
- Set `APP_ENV=production`, `APP_DEBUG=false`, and correct `APP_URL` in `.env`.
- Use a dedicated MySQL user with access only to the production database.
- Run `php artisan migrate --force` after taking a database backup.
- Run `php artisan storage:link` once.
- Run `php artisan optimize:clear` and then `php artisan optimize`.
- Configure HTTPS/SSL, Cloudflare or server firewall, and automatic backups.
- Create only trusted admin users and use strong passwords.
- Replace sample seeded content, phone, email, WhatsApp and address in Admin > Site Settings.
- Review all published services, blogs and case studies before indexing.
- Keep case studies anonymous unless the client has approved disclosure.

## Security notes
- Admin pages are protected by Filament authentication.
- Public contact form uses CSRF protection, rate limiting, honeypot spam check and validation.
- Sensitive contact leads are stored in the private admin panel.
- Security headers middleware adds browser hardening headers.
- Do not collect sensitive documents through the public contact form.

## Recommended server
- Ubuntu LTS
- Nginx
- PHP-FPM 8.4+
- MySQL 8.4 LTS
- Redis for queue/cache if traffic increases
- Daily database backups and weekly full-site backups
