import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

let gsapInitialized = false;

/**
 * Register GSAP plugins and bind reusable scroll-reveal animations.
 */
export function initGsap() {
    if (gsapInitialized) {
        return { gsap, ScrollTrigger };
    }

    gsap.registerPlugin(ScrollTrigger);
    gsapInitialized = true;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealTargets = document.querySelectorAll('[data-gsap-reveal]');

    if (!prefersReducedMotion && revealTargets.length > 0) {
        revealTargets.forEach((element) => {
            gsap.fromTo(
                element,
                { autoAlpha: 0, y: 28 },
                {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.75,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: element,
                        start: 'top 85%',
                        once: true,
                    },
                }
            );
        });

        window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
    }

    window.SPTRDITZ = window.SPTRDITZ || {};
    window.SPTRDITZ.gsap = gsap;
    window.SPTRDITZ.ScrollTrigger = ScrollTrigger;

    return { gsap, ScrollTrigger };
}

export { gsap, ScrollTrigger };