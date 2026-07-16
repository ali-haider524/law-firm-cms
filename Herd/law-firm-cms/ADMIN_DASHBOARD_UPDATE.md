# Quick Legal Corporation Admin Dashboard Update

This update changes only the authenticated Filament admin dashboard presentation and data summaries.

## Added dashboard sections

- Business overview statistics for services, leads, posts, team members, case studies and site settings.
- Quick actions for common admin tasks.
- Recent confidential leads list with status, priority and unread indicators.
- Content readiness summary for services, blog posts and case studies.

## Safety notes

- No database migration was added.
- No public route, controller, model, resource form or website view was changed.
- Confidential lead message contents are not displayed on the dashboard; only operational metadata is shown.
- Dashboard widgets remain behind the existing Filament authentication and `is_admin` / `is_active` access checks.
- Dashboard polling is disabled to avoid unnecessary repeated database queries.

## After copying the update

Run:

```bash
php artisan optimize:clear
```

Then sign in to `/admin` and refresh the dashboard.
