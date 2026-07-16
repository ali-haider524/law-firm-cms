# Quick Legal Corporation CMS Admin Guide

## Brand and contact settings
Open **Admin → Site Settings**.

Recommended important keys:

- `firm_name` — public website name
- `logo` — upload logo image
- `favicon` — upload favicon image
- `theme_preset` — choose whole website theme
- `phone` — public phone number
- `whatsapp` — WhatsApp number. The system accepts common Pakistan formats and converts them into a working WhatsApp link.
- `email` — public email address
- `address` — public city/address text

When a setting is saved, website cache is cleared automatically.

## Team photos, service images, logo and favicon
Upload images from the relevant admin form. Uploaded images are stored as public website media and shown through the protected `/media/...` route. This route only serves allowed image folders: `site`, `team`, `services`, `posts`, and `case-studies`.

If an old image was uploaded before this version and does not show, open the record, upload/save the image again, and it will use the correct public media storage.

## Contact form and leads
The public contact form saves inquiries into **Admin → Confidential Leads**.

The lead system includes:

- client name, phone, email and service interest
- private status workflow
- private priority field
- internal admin notes
- source/IP/user-agent fields for spam review

Email notifications require real SMTP settings in `.env`. Without SMTP, leads still save in the admin panel.

## WhatsApp button
The floating WhatsApp button and contact page WhatsApp button use the `whatsapp` setting. The admin can enter numbers in common local formats; the system normalizes them for the WhatsApp link.

## Deployment checks
Before production deployment:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Use `APP_DEBUG=false` on production.

## Website font style

Go to **Site Settings** and open the setting whose key is `font_family`.
Choose **Font Choice**, select the preferred style, and save.

- **Professional Sans**: recommended clean corporate style.
- **Modern Sans**: compact contemporary style.
- **System UI**: familiar device-native appearance.
- **Classic Legal**: readable sans-serif body with restrained serif headings.
- **Traditional Serif**: serif headings and body text.

The saved choice applies to all public pages immediately after refresh. Heading and body typography are handled separately so legal-style headings remain readable without making paragraphs heavy.
