import './script.js';
import { initGsap } from './animations/gsap-init.js';
import { initPageTransitions } from './animations/page-transition.js';
import { init3dEngine } from './3d/engine.js';
import { initHero3d } from './3d/hero-3d.js';
import { initScrollytelling3d } from './3d/scrollytelling-3d.js';
import { initHomeFloatingAndIg } from './3d/home-floating-ig.js';
import { initClothingRail } from './3d/clothing-rail.js';
import { initTryTheLook } from './3d/try-the-look.js';
import { initShopCarousel3d } from './3d/shop-carousel-3d.js';
import { initProductViewer } from './3d/product-viewer.js';
import { initCartDrawer } from './cart/cart-drawer.js';

const bootInteractiveModules = () => {
    initPageTransitions();
    initGsap();
    initCartDrawer();
    initHomeFloatingAndIg();
    initClothingRail();
    initTryTheLook();
    initShopCarousel3d();
    initProductViewer();
    initScrollytelling3d();
    initHero3d().catch(() => {
        // Fallback gracefully to 2D emblem if Hero 3D fails to boot.
    });
    init3dEngine().catch(() => {
        // Fallback gracefully to 2D UI if 3D bootstrap fails unexpectedly.
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootInteractiveModules, { once: true });
} else {
    bootInteractiveModules();
}