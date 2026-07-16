(() => {
    'use strict';

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
        } else {
            callback();
        }
    };

    const safeRead = (storage, key) => {
        try { return storage.getItem(key); } catch (_) { return null; }
    };

    const safeWrite = (storage, key, value) => {
        try { storage.setItem(key, value); } catch (_) { /* Storage can be blocked in privacy modes. */ }
    };

    const initializePopup = (popup, options = {}) => {
        if (!(popup instanceof HTMLElement)) return false;
        if (popup.dataset.popupController === 'v23') return true;

        popup.dataset.popupController = 'v23';

        const popupId = popup.dataset.popupId || 'general';
        const popupVersion = popup.dataset.popupVersion || '1';
        const frequency = popup.dataset.popupFrequency || 'once_per_session';
        const dismissible = popup.dataset.popupDismissible === '1';
        const overlayStyle = popup.dataset.popupOverlay || 'none';
        const delay = Math.min(Math.max(Number(popup.dataset.popupDelay || 0), 0), 30) * 1000;
        const preview = options.preview === true || popup.dataset.popupPreview === '1';
        const storageKey = `qlc-website-popup-${popupId}-v${popupVersion}`;
        let lastFocusedElement = null;
        let closeTimer = null;

        const alreadySeen = () => {
            if (preview || frequency === 'every_visit') return false;
            if (frequency === 'once_per_day') {
                return safeRead(window.localStorage, storageKey) === new Date().toISOString().slice(0, 10);
            }
            return safeRead(window.sessionStorage, storageKey) === 'seen';
        };

        const rememberSeen = () => {
            if (preview) return;
            if (frequency === 'once_per_day') {
                safeWrite(window.localStorage, storageKey, new Date().toISOString().slice(0, 10));
            } else if (frequency === 'once_per_session') {
                safeWrite(window.sessionStorage, storageKey, 'seen');
            }
        };

        const finalizeClose = () => {
            popup.hidden = true;
            popup.classList.remove('is-visible');
            document.body.classList.remove('site-popup-scroll-lock');
            if (lastFocusedElement instanceof HTMLElement && overlayStyle === 'modal') {
                lastFocusedElement.focus();
            }
        };

        const closePopup = () => {
            rememberSeen();
            popup.classList.remove('is-visible');
            window.clearTimeout(closeTimer);
            closeTimer = window.setTimeout(finalizeClose, 220);
        };

        const openPopup = () => {
            if (!document.documentElement.contains(popup)) return;
            lastFocusedElement = document.activeElement;
            popup.hidden = false;
            if (overlayStyle === 'modal') document.body.classList.add('site-popup-scroll-lock');
            window.requestAnimationFrame(() => popup.classList.add('is-visible'));

            if (overlayStyle === 'modal') {
                const focusTarget = popup.querySelector('[data-popup-dismiss], [data-popup-action]');
                if (focusTarget instanceof HTMLElement) focusTarget.focus();
            }
        };

        // The popup is rendered visible by Laravel as a no-JavaScript fail-safe.
        // Hide it immediately only when frequency or delay requires it.
        if (alreadySeen()) {
            popup.hidden = true;
            popup.classList.remove('is-visible');
            return true;
        }

        if (delay > 0) {
            popup.hidden = true;
            popup.classList.remove('is-visible');
            window.setTimeout(openPopup, delay);
        } else {
            openPopup();
        }

        const image = popup.querySelector('[data-popup-image]');
        if (image instanceof HTMLImageElement) {
            let fallbackTried = false;
            const handleError = () => {
                const fallbackSrc = image.dataset.popupFallbackSrc;
                if (!fallbackTried && fallbackSrc && fallbackSrc !== image.currentSrc && fallbackSrc !== image.src) {
                    fallbackTried = true;
                    image.src = fallbackSrc;
                    return;
                }

                const media = image.closest('[data-popup-media]');
                if (media instanceof HTMLElement) media.hidden = true;
                const fallback = popup.querySelector('[data-popup-image-fallback]');
                if (fallback instanceof HTMLElement) fallback.hidden = false;
            };
            image.addEventListener('error', handleError);
            if (image.complete && image.naturalWidth === 0) handleError();
        }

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

        return true;
    };

    const fetchPopup = async (mount, preview = false) => {
        const endpoint = mount.dataset.popupEndpoint;
        if (!endpoint) return false;

        const url = new URL(endpoint, window.location.origin);
        url.searchParams.set('home', mount.dataset.popupHome === '1' ? '1' : '0');
        url.searchParams.set('path', mount.dataset.popupPath || window.location.pathname);
        url.searchParams.set('_', String(Date.now()));

        try {
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) return false;
            const payload = await response.json();
            if (!payload || payload.active !== true || typeof payload.html !== 'string' || payload.html.trim() === '') {
                return false;
            }

            mount.innerHTML = payload.html;
            const popup = mount.querySelector('[data-site-popup]');
            if (popup instanceof HTMLElement) popup.dataset.popupPreview = preview ? '1' : '0';
            return initializePopup(popup, { preview });
        } catch (error) {
            console.warn('Website popup could not be loaded.', error);
            return false;
        }
    };

    ready(() => {
        const mount = document.querySelector('[data-popup-mount]');
        if (!(mount instanceof HTMLElement)) return;

        const preview = mount.dataset.popupPreview === '1';
        const existing = mount.querySelector('[data-site-popup]');
        if (existing instanceof HTMLElement) existing.dataset.popupPreview = preview ? '1' : '0';

        if (!initializePopup(existing, { preview })) {
            fetchPopup(mount, preview);
        }

        window.QuickLegalPopup = {
            refresh: () => {
                mount.innerHTML = '';
                return fetchPopup(mount, true);
            },
            clearSeen: () => {
                try {
                    Object.keys(window.sessionStorage)
                        .filter((key) => key.startsWith('qlc-website-popup-'))
                        .forEach((key) => window.sessionStorage.removeItem(key));
                    Object.keys(window.localStorage)
                        .filter((key) => key.startsWith('qlc-website-popup-'))
                        .forEach((key) => window.localStorage.removeItem(key));
                } catch (_) { /* Ignore restricted storage. */ }
            },
        };
    });
})();
