# Popup re-analysis fix v21

The popup failed intermittently because three different JavaScript bundles attempted to control the same hidden element, while the server-side view composer silently returned no popup when an exception occurred. This update:

- uses one dedicated popup controller only;
- always loads that controller with `defer`;
- renders the active popup server-side when available;
- falls back to a no-cache JSON endpoint if the server-rendered popup is absent;
- retries uploaded poster images through both `/media/...` and `/storage/...` URLs;
- shows a readable fallback instead of silently hiding an image-only popup;
- versions browser frequency keys using the record update timestamp;
- reports server-side popup resolution errors instead of suppressing them silently.

No service, contact, admin, theme, SEO, security, or database-content functionality was removed.
