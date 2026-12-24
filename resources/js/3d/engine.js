/**
 * SPTRDITZ 3D Engine Bootstrap
 * Lazily loads Three.js and @google/model-viewer only when a 3D mount point exists on the page,
 * keeping initial JS parse/hydration fast for Core Web Vitals (LCP / INP).
 */

let threeModulePromise = null;
let modelViewerModulePromise = null;

/**
 * Check whether the browser supports WebGL rendering.
 */
export function isWebGLAvailable() {
    try {
        const canvas = document.createElement('canvas');

        return Boolean(
            window.WebGLRenderingContext &&
                (canvas.getContext('webgl2') || canvas.getContext('webgl'))
        );
    } catch {
        return false;
    }
}

/**
 * Cap device pixel ratio to avoid GPU bottlenecks on high-DPI mobile screens.
 */
export function getAdaptivePixelRatio() {
    return Math.min(window.devicePixelRatio || 1, 2);
}

/**
 * Lazily load Three.js core module (cached across calls; resets cache on failure so retries work).
 */
export function loadThree() {
    if (!threeModulePromise) {
        threeModulePromise = import('three').catch((error) => {
            threeModulePromise = null;
            throw error;
        });
    }

    return threeModulePromise;
}

/**
 * Lazily load <model-viewer> web component (cached across calls; resets cache on failure).
 */
export function loadModelViewer() {
    if (!modelViewerModulePromise) {
        modelViewerModulePromise = import('@google/model-viewer').catch((error) => {
            modelViewerModulePromise = null;
            throw error;
        });
    }

    return modelViewerModulePromise;
}

/**
 * Fetch active product data (with 2D/3D URLs and material_tags) from Laravel JSON API.
 */
export async function fetchProductsFor3d(slug = null, options = {}) {
    const normalizedSlug = typeof slug === 'string' ? slug.trim() : '';
    const endpoint = normalizedSlug !== ''
        ? `/api/products/${encodeURIComponent(normalizedSlug)}`
        : '/api/products';

    const response = await fetch(endpoint, {
        signal: options.signal,
        headers: {
            Accept: 'application/json',
        },
    });

    if (!response.ok) {
        throw new Error(`Failed to fetch 3D product data (${response.status})`);
    }

    const payload = await response.json();

    return payload.data ?? null;
}

/**
 * Initialize 3D modules when corresponding DOM mount points are present.
 */
export async function init3dEngine() {
    const hasThreeCanvas = Boolean(
        document.querySelector('[data-hero-3d], [data-scrollytelling-3d]')
    );
    const hasModelViewer = Boolean(
        document.querySelector('model-viewer, [data-product-viewer-3d]')
    );

    const api = {
        isWebGLAvailable,
        getAdaptivePixelRatio,
        loadThree,
        loadModelViewer,
        fetchProductsFor3d,
        threeReady: false,
        modelViewerReady: false,
    };

    window.SPTRDITZ = window.SPTRDITZ || {};
    window.SPTRDITZ.threeEngine = api;

    try {
        if (hasThreeCanvas && isWebGLAvailable()) {
            await loadThree();
            api.threeReady = true;
            document.dispatchEvent(new CustomEvent('sptrditz:three-ready'));
        }

        if (hasModelViewer) {
            await loadModelViewer();
            api.modelViewerReady = true;
            document.dispatchEvent(new CustomEvent('sptrditz:model-viewer-ready'));
        }
    } catch (error) {
        document.dispatchEvent(
            new CustomEvent('sptrditz:3d-error', {
                detail: { message: error instanceof Error ? error.message : 'Unknown 3D load error' },
            })
        );
    }

    return api;
}