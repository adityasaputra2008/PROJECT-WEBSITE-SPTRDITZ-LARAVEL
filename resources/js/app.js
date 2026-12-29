import './script.js';
import { initGsap } from './animations/gsap-init.js';
import { init3dEngine } from './3d/engine.js';
import { initClothingRail } from './3d/clothing-rail.js';
import { initProductViewer } from './3d/product-viewer.js';
import { initCartDrawer } from './cart/cart-drawer.js';

const bootInteractiveModules = () => {
    initGsap();
    initCartDrawer();
    initClothingRail();
    initProductViewer();
    init3dEngine().catch(() => {
        // Fallback gracefully to 2D UI if 3D bootstrap fails unexpectedly.
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootInteractiveModules, { once: true });
} else {
    bootInteractiveModules();
}