import './script.js';
import { initGsap } from './animations/gsap-init.js';
import { init3dEngine } from './3d/engine.js';

const bootInteractiveModules = () => {
    initGsap();
    init3dEngine().catch(() => {
        // Fallback gracefully to 2D UI if 3D bootstrap fails unexpectedly.
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootInteractiveModules, { once: true });
} else {
    bootInteractiveModules();
}