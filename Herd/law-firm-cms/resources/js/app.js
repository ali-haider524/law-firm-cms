document.addEventListener('DOMContentLoaded', () => {
    if (!window.__quickLegalMenuReady) {
        window.__quickLegalMenuReady = true;

        const toggle = document.querySelector('[data-mobile-toggle]');
        const header = document.querySelector('[data-site-header]');

        if (toggle && header) {
            const closeMenu = () => {
                header.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Open menu');
            };

            toggle.addEventListener('click', () => {
                const open = header.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            });

            document.querySelectorAll('[data-main-nav] a').forEach((link) => {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && header.classList.contains('is-open')) {
                    closeMenu();
                }
            });
        }
    }

    if (window.__quickLegalPopupReady) return;
    window.__quickLegalPopupReady = true;

    const popup = document.querySelector('[data-site-popup]');
    if (!popup) return;

    const popupId = popup.dataset.popupId || 'general';
    const frequency = popup.dataset.popupFrequency || 'once_per_session';
    const dismissible = popup.dataset.popupDismissible === '1';
    const delay = Math.min(Math.max(Number(popup.dataset.popupDelay || 0), 0), 30) * 1000;
    const storageKey = `qlc-website-popup-${popupId}`;
    let lastFocusedElement = null;

    const safelyRead = (storage, key) => {
        try { return storage.getItem(key); } catch (_) { return null; }
    };

    const safelyWrite = (storage, key, value) => {
        try { storage.setItem(key, value); } catch (_) { /* Storage can be blocked by privacy mode. */ }
    };

    const alreadySeen = () => {
        if (frequency === 'every_visit') return false;
        if (frequency === 'once_per_day') {
            return safelyRead(window.localStorage, storageKey) === new Date().toISOString().slice(0, 10);
        }

        return safelyRead(window.sessionStorage, storageKey) === 'seen';
    };

    const rememberSeen = () => {
        if (frequency === 'once_per_day') {
            safelyWrite(window.localStorage, storageKey, new Date().toISOString().slice(0, 10));
        } else if (frequency === 'once_per_session') {
            safelyWrite(window.sessionStorage, storageKey, 'seen');
        }
    };

    const closePopup = () => {
        rememberSeen();
        popup.hidden = true;
        document.body.classList.remove('site-popup-open');
        if (lastFocusedElement instanceof HTMLElement) lastFocusedElement.focus();
    };

    const openPopup = () => {
        lastFocusedElement = document.activeElement;
        popup.hidden = false;
        document.body.classList.add('site-popup-open');
        const focusTarget = popup.querySelector('[data-popup-dismiss], [data-popup-action]');
        if (focusTarget instanceof HTMLElement) focusTarget.focus();
    };

    if (alreadySeen()) return;

    window.setTimeout(openPopup, delay);

    popup.querySelectorAll('[data-popup-action]').forEach((action) => {
        action.addEventListener('click', rememberSeen);
    });

    if (dismissible) {
        popup.querySelectorAll('[data-popup-dismiss]').forEach((control) => {
            control.addEventListener('click', closePopup);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !popup.hidden) closePopup();
        });
    }
});
