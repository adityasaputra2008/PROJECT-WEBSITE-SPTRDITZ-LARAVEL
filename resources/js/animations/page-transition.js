/**
 * Smooth Page Transition & 3D Route Loading Indicator.
 * Resets cleanly on pageshow (bfcache Back/Forward) and respects prefers-reduced-motion.
 */
export function initPageTransitions() {
    const bar = document.querySelector('[data-page-transition-bar]');
    const pill = document.querySelector('[data-page-transition-pill]');

    if (!bar && !pill) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const resetState = () => {
        document.body.classList.remove('is-page-leaving');
        bar?.classList.remove('is-active');
        pill?.classList.remove('is-active');
    };

    window.addEventListener('pageshow', resetState);
    resetState();

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!anchor) {
            return;
        }

        if (
            anchor.hasAttribute('download') ||
            anchor.hasAttribute('data-cart-drawer-open') ||
            anchor.target === '_blank'
        ) {
            return;
        }

        const rawHref = anchor.getAttribute('href') || '';
        if (rawHref === '' || rawHref.startsWith('#') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(anchor.href, window.location.origin);
        } catch {
            return;
        }

        if (targetUrl.origin !== window.location.origin) {
            return;
        }

        if (targetUrl.pathname.startsWith('/admin')) {
            return;
        }

        if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
            return;
        }

        bar?.classList.add('is-active');
        pill?.classList.add('is-active');

        if (!prefersReducedMotion) {
            event.preventDefault();
            document.body.classList.add('is-page-leaving');
            window.setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 170);
        }
    });
}