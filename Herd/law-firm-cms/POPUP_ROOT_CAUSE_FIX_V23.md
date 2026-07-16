# Website Popup Root-Cause Fix v23

## Confirmed root cause

The backend query, JSON endpoint, Blade partial, active schedule, preview flag, image URL generation, and dedicated popup JavaScript were all returning/initializing the popup correctly.

The popup remained invisible because the CSS set the dialog itself to `opacity: 0`, but no rule ever restored the dialog opacity to `1`. The parent `.site-popup` became visible, and position transforms updated correctly, yet the child `.site-popup__dialog` stayed fully transparent.

## Correction

- The popup dialog now remains visible by default.
- The parent popup controls fade-in/fade-out.
- The native `hidden` attribute still controls delay, schedule, frequency and dismissed state.
- An explicit `.site-popup.is-visible .site-popup__dialog` safeguard prevents stale or third-party CSS overrides.
- No database, route, controller, model, admin resource, service, lead, theme or security behaviour was changed.

## Verification

- Source CSS and public fallback CSS are synchronized.
- Production Vite assets were rebuilt.
- Popup JavaScript syntax was checked.
- PHP and Blade syntax were checked.
