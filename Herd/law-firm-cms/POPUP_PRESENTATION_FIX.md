# Popup Presentation Fix

This update only changes the website popup feature.

## Fixed
- Popup images are now permitted by the secure `/media/popups/...` route.
- Popups can float without darkening or locking the whole webpage.
- Admin controls were added for position and overlay strength.
- Smooth open/close motion and mobile layouts were added.
- Missing images automatically hide their empty media area.

## Apply
Run:

```bash
php artisan migrate
php artisan optimize:clear
```

For existing popups, edit the popup and choose:
- **Popup Position:** Centered Floating Card or Bottom-Right Notification
- **Background Overlay:** No Overlay
