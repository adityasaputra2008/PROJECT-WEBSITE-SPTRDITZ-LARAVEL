import gsap from 'gsap';

/**
 * Initialize Product Detail 3D / 360° Viewer & 2D Front/Back 3D Tilt/Flip fallback.
 */
export function initProductViewer() {
    const root = document.querySelector('[data-product-viewer]');
    if (!root) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const modelPanel = root.querySelector('[data-viewer-panel="3d"]');
    const flipPanel = root.querySelector('[data-viewer-panel="2d"]');
    const modelViewer = root.querySelector('model-viewer');
    const tiltWrapper = root.querySelector('[data-viewer-tilt]');
    const flipCard = root.querySelector('[data-viewer-flip-card]');
    const badgeText = root.querySelector('[data-viewer-badge-text]');

    const modeButtons = Array.from(root.querySelectorAll('[data-viewer-mode]'));
    const sideButtons = Array.from(root.querySelectorAll('[data-viewer-side]'));
    const zoomBtn = root.querySelector('[data-viewer-zoom]');
    const reset3dBtn = root.querySelector('[data-viewer-reset-3d]');
    const rotate3dBtn = root.querySelector('[data-viewer-autorotate]');
    const controls2d = root.querySelector('[data-viewer-controls-2d]');
    const controls3d = root.querySelector('[data-viewer-controls-3d]');

    let activeSide = 'front';
    let isZoomed = false;

    const setMode = (mode) => {
        const is3d = mode === '3d' && Boolean(modelPanel && modelViewer);

        modeButtons.forEach((btn) => {
            const active = btn.dataset.viewerMode === (is3d ? '3d' : '2d');
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', String(active));
        });

        if (modelPanel) modelPanel.hidden = !is3d;
        if (flipPanel) flipPanel.hidden = is3d;
        if (controls3d) controls3d.hidden = !is3d;
        if (controls2d) controls2d.hidden = is3d;

        if (badgeText) {
            badgeText.textContent = is3d
                ? '3D 360° • DRAG TO ROTATE • SCROLL TO ZOOM'
                : '3D TILT • CLICK FRONT / BACK TO FLIP';
        }
    };

    const setSide = (side, animate = true) => {
        activeSide = side === 'back' ? 'back' : 'front';

        sideButtons.forEach((btn) => {
            const active = btn.dataset.viewerSide === activeSide;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', String(active));
        });

        if (!flipCard) {
            return;
        }

        const targetAngle = activeSide === 'back' ? 180 : 0;
        if (!animate || prefersReducedMotion) {
            gsap.set(flipCard, { rotateY: targetAngle });

            return;
        }

        gsap.to(flipCard, {
            rotateY: targetAngle,
            duration: 0.72,
            ease: 'power3.inOut',
        });
    };

    // Mode toggle (3D <-> 2D)
    modeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            setMode(btn.dataset.viewerMode);
        });
    });

    // Front / Back 3D flip toggle
    sideButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextSide = btn.dataset.viewerSide === 'back' ? 'back' : 'front';
            if (nextSide !== activeSide) {
                setSide(nextSide, true);
            }
        });
    });

    // 2D Zoom toggle
    zoomBtn?.addEventListener('click', () => {
        isZoomed = !isZoomed;
        flipPanel?.classList.toggle('is-zoomed', isZoomed);
        zoomBtn.classList.toggle('is-active', isZoomed);
        zoomBtn.setAttribute('aria-pressed', String(isZoomed));
        zoomBtn.textContent = isZoomed ? 'Zoom 1x' : 'Zoom +';
    });

    // Interactive 3D Pointer Tilt on 2D Fallback Stage
    if (flipPanel && tiltWrapper && !prefersReducedMotion) {
        flipPanel.addEventListener('pointermove', (event) => {
            const rect = flipPanel.getBoundingClientRect();
            const normX = (event.clientX - rect.left) / rect.width - 0.5; // -0.5 .. 0.5
            const normY = (event.clientY - rect.top) / rect.height - 0.5;

            gsap.to(tiltWrapper, {
                rotateY: normX * 22,
                rotateX: -normY * 16,
                duration: 0.3,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        });

        flipPanel.addEventListener('pointerleave', () => {
            gsap.to(tiltWrapper, {
                rotateY: 0,
                rotateX: 0,
                duration: 0.65,
                ease: 'elastic.out(1, 0.6)',
            });
        });
    }

    // 3D Model Viewer Controls (Reset Camera, Auto-Rotate, and Error Fallback)
    if (modelViewer) {
        reset3dBtn?.addEventListener('click', () => {
            modelViewer.cameraOrbit = '0deg 75deg auto';
            modelViewer.fieldOfView = 'auto';
            if (typeof modelViewer.resetTurntableRotation === 'function') {
                modelViewer.resetTurntableRotation();
            }
        });

        rotate3dBtn?.addEventListener('click', () => {
            const nextRotate = !modelViewer.hasAttribute('auto-rotate');
            if (nextRotate) {
                modelViewer.setAttribute('auto-rotate', '');
            } else {
                modelViewer.removeAttribute('auto-rotate');
            }
            rotate3dBtn.classList.toggle('is-active', nextRotate);
            rotate3dBtn.setAttribute('aria-pressed', String(nextRotate));
        });

        // Graceful fallback to 2D Front/Back if .glb fails to load
        modelViewer.addEventListener('error', () => {
            setMode('2d');
        });
    }

    // Initialize default mode based on whether a 3D model is present
    const has3d = root.dataset.has3d === 'true';
    setMode(has3d ? '3d' : '2d');
    setSide('front', false);
}