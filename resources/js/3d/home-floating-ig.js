import gsap from 'gsap';

/**
 * Initialize Home Floating 3D Product Grid hover tilt & Instagram Feed horizontal carousel.
 */
export function initHomeFloatingAndIg() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Subtle 3D Hover Tilt on Floating Product Grid cards
    if (!prefersReducedMotion) {
        const floatingCards = document.querySelectorAll('[data-floating-grid] .product-card');

        floatingCards.forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                const rect = card.getBoundingClientRect();
                const relX = (event.clientX - rect.left) / Math.max(rect.width, 1) - 0.5;
                const relY = (event.clientY - rect.top) / Math.max(rect.height, 1) - 0.5;

                gsap.to(card, {
                    rotateY: relX * 12,
                    rotateX: -relY * 10,
                    y: -10,
                    scale: 1.02,
                    duration: 0.28,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            });

            card.addEventListener('pointerleave', () => {
                gsap.to(card, {
                    rotateY: 0,
                    rotateX: 0,
                    y: 0,
                    scale: 1,
                    duration: 0.55,
                    ease: 'power3.out',
                    overwrite: 'auto',
                });
            });
        });
    }

    // 2. Instagram Feed Horizontal Carousel (Arrows + Mouse Drag)
    const igRoot = document.querySelector('[data-ig-feed]');
    if (!igRoot) {
        return;
    }

    const track = igRoot.querySelector('[data-ig-track]');
    const prevBtn = igRoot.querySelector('[data-ig-prev]');
    const nextBtn = igRoot.querySelector('[data-ig-next]');

    if (!track) {
        return;
    }

    const scrollStep = () => Math.max(260, track.clientWidth * 0.65);

    prevBtn?.addEventListener('click', () => {
        track.scrollBy({ left: -scrollStep(), behavior: 'smooth' });
    });

    nextBtn?.addEventListener('click', () => {
        track.scrollBy({ left: scrollStep(), behavior: 'smooth' });
    });

    // Pointer drag scrolling with click-vs-drag guard
    let isDown = false;
    let startX = 0;
    let startScrollLeft = 0;
    let dragged = false;

    track.addEventListener('pointerdown', (event) => {
        if (event.button !== undefined && event.button !== 0) return;
        isDown = true;
        dragged = false;
        startX = event.clientX;
        startScrollLeft = track.scrollLeft;
        track.classList.add('is-dragging');
    });

    window.addEventListener(
        'pointermove',
        (event) => {
            if (!isDown) return;
            const dx = event.clientX - startX;
            if (Math.abs(dx) > 6) {
                dragged = true;
            }
            track.scrollLeft = startScrollLeft - dx;
        },
        { passive: true }
    );

    const stopDrag = () => {
        if (!isDown) return;
        isDown = false;
        track.classList.remove('is-dragging');
    };

    window.addEventListener('pointerup', stopDrag);
    window.addEventListener('pointercancel', stopDrag);

    track.addEventListener('click', (event) => {
        if (dragged) {
            event.preventDefault();
            dragged = false;
        }
    });
}