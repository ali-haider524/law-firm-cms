document.addEventListener('DOMContentLoaded', () => {
    if (window.__quickLegalMenuReady) return;
    window.__quickLegalMenuReady = true;

    const toggle = document.querySelector('[data-mobile-toggle]');
    const header = document.querySelector('[data-site-header]');

    if (!toggle || !header) return;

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
        if (event.key === 'Escape' && header.classList.contains('is-open')) closeMenu();
    });
});
