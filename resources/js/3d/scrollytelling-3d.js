import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { getAdaptivePixelRatio, isWebGLAvailable, loadThree } from './engine.js';

/**
 * Initialize Home Scrollytelling 3D Flagship Showcase (Drop 01).
 * Uses GSAP ScrollTrigger for scroll-driven 3D rotation/zoom + feature highlight steps,
 * and supports real-time variant/color switching on either a .glb model or a 3D double-sided garment sculpture.
 */
export function initScrollytelling3d() {
    const section = document.querySelector('[data-scrollytelling-3d]');
    if (!section) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const stageCard = section.querySelector('[data-scrolly-stage]');
    const canvas = section.querySelector('[data-scrolly-canvas]');
    const fallbackImg = section.querySelector('[data-scrolly-fallback-img]');
    const hudLabel = section.querySelector('[data-scrolly-hud-label]');
    const hudDot = section.querySelector('[data-scrolly-hud-dot]');
    const progressEl = section.querySelector('[data-scrolly-progress]');
    const steps = Array.from(section.querySelectorAll('[data-scrolly-step]'));
    const variantButtons = Array.from(section.querySelectorAll('[data-scrolly-variant]'));

    const modelUrl = (section.dataset.modelUrl || '').trim();
    const defaultFrontUrl = (section.dataset.frontUrl || '').trim();
    const defaultBackUrl = (section.dataset.backUrl || '').trim();

    // Shared scroll-driven animation state
    const scrollState = {
        progress: 0,
        rotationY: 0,
        rotationX: 0.04,
        cameraZ: 5.4,
        spinPulse: 0,
    };

    const setActiveStep = (activeIndex) => {
        steps.forEach((step, idx) => {
            step.classList.toggle('is-active', idx === activeIndex);
        });

        if (progressEl) {
            const num = String(activeIndex + 1).padStart(2, '0');
            const total = String(steps.length).padStart(2, '0');
            progressEl.textContent = `${num} / ${total}`;
        }
    };

    // Bind GSAP ScrollTrigger for step highlights + smooth 3D rotation & zoom
    if (steps.length > 0) {
        setActiveStep(0);

        steps.forEach((step, index) => {
            ScrollTrigger.create({
                trigger: step,
                start: 'top 58%',
                end: 'bottom 42%',
                onEnter: () => setActiveStep(index),
                onEnterBack: () => setActiveStep(index),
            });
        });

        if (!prefersReducedMotion) {
            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: section.querySelector('[data-scrolly-steps]') || section,
                    start: 'top 72%',
                    end: 'bottom 78%',
                    scrub: 1.1,
                },
            });

            // 0 -> 33%: Slight heroic angle + zoom in to chest artwork
            tl.to(scrollState, {
                rotationY: 0.45,
                rotationX: 0.08,
                cameraZ: 4.25,
                ease: 'none',
                duration: 1,
            })
                // 33 -> 68%: Smooth 180-deg flip to reveal real back sigil artwork
                .to(scrollState, {
                    rotationY: Math.PI,
                    rotationX: 0.03,
                    cameraZ: 4.55,
                    ease: 'none',
                    duration: 1.2,
                })
                // 68 -> 100%: Complete 360-deg showcase pull-back
                .to(scrollState, {
                    rotationY: Math.PI * 2,
                    rotationX: 0.04,
                    cameraZ: 5.1,
                    ease: 'none',
                    duration: 1,
                });
        }
    }

    // Fallback-only variant switcher updater (also enhanced once Three.js boots)
    let onVariantChange3d = null;

    variantButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            variantButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', String(active));
            });

            const variant = {
                name: btn.dataset.variantName || 'Cyber Chrome Blue',
                color: btn.dataset.variantColor || '#4ea3ff',
                frontUrl: btn.dataset.variantFront || defaultFrontUrl,
                backUrl: btn.dataset.variantBack || defaultBackUrl,
            };

            if (hudLabel) {
                hudLabel.textContent = `DROP 01 • ${variant.name.toUpperCase()}`;
            }
            if (hudDot) {
                hudDot.style.background = variant.color;
            }
            if (fallbackImg && variant.frontUrl) {
                fallbackImg.src = variant.frontUrl;
            }

            if (typeof onVariantChange3d === 'function') {
                onVariantChange3d(variant);
            }
        });
    });

    if (!canvas || !stageCard || !isWebGLAvailable()) {
        return;
    }

    // Lazy-boot Three.js when scrollytelling approaches viewport
    let booted = false;

    const bootThreeScrollytelling = async () => {
        if (booted) {
            return;
        }
        booted = true;

        try {
            const [THREE, { RoomEnvironment }] = await Promise.all([
                loadThree(),
                import('three/examples/jsm/environments/RoomEnvironment.js'),
            ]);

            const renderer = new THREE.WebGLRenderer({
                canvas,
                antialias: true,
                alpha: true,
                powerPreference: 'high-performance',
            });

            const getDpr = () =>
                window.innerWidth < 768
                    ? Math.min(getAdaptivePixelRatio(), 1.5)
                    : getAdaptivePixelRatio();

            renderer.setPixelRatio(getDpr());
            renderer.toneMapping = THREE.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.12;
            renderer.outputColorSpace = THREE.SRGBColorSpace;

            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 100);
            camera.position.set(0, 0, scrollState.cameraZ);

            const pmrem = new THREE.PMREMGenerator(renderer);
            const roomEnv = new RoomEnvironment();
            const envTexture = pmrem.fromScene(roomEnv, 0.04).texture;
            scene.environment = envTexture;
            roomEnv.dispose();
            pmrem.dispose();

            // Cinematic studio lights
            const keyLight = new THREE.DirectionalLight(0xffffff, 2.4);
            keyLight.position.set(3.5, 4.5, 5.5);
            scene.add(keyLight);

            const accentRimLight = new THREE.PointLight(0x4ea3ff, 22, 18);
            accentRimLight.position.set(-3.4, 1.4, 3.2);
            scene.add(accentRimLight);

            const backFillLight = new THREE.PointLight(0xdbe8ff, 12, 16);
            backFillLight.position.set(2.8, -1.8, -3.8);
            scene.add(backFillLight);

            const productPivot = new THREE.Group();
            scene.add(productPivot);

            // Subtle chrome halo ring framing the garment in 3D space
            const ringGeo = new THREE.TorusGeometry(1.78, 0.018, 16, 96);
            const ringMat = new THREE.MeshPhysicalMaterial({
                color: new THREE.Color(0x4ea3ff),
                emissive: new THREE.Color(0x163460),
                emissiveIntensity: 0.7,
                metalness: 0.95,
                roughness: 0.14,
                clearcoat: 1.0,
            });
            const haloRing = new THREE.Mesh(ringGeo, ringMat);
            haloRing.position.z = -0.35;
            scene.add(haloRing);

            const textureLoader = new THREE.TextureLoader();
            const textureCache = new Map();

            const loadTextureCached = (url) => {
                if (!url) {
                    return Promise.resolve(null);
                }
                if (textureCache.has(url)) {
                    return textureCache.get(url);
                }

                const promise = new Promise((resolve) => {
                    textureLoader.load(
                        url,
                        (tex) => {
                            tex.colorSpace = THREE.SRGBColorSpace;
                            tex.anisotropy = Math.min(4, renderer.capabilities.getMaxAnisotropy());
                            resolve(tex);
                        },
                        undefined,
                        () => resolve(null)
                    );
                });

                textureCache.set(url, promise);

                return promise;
            };

            let glbMeshes = [];
            let frontMat = null;
            let backMat = null;

            if (modelUrl !== '') {
                // Load real .glb flagship model with self-hosted Draco decompression
                const [{ GLTFLoader }, { DRACOLoader }] = await Promise.all([
                    import('three/examples/jsm/loaders/GLTFLoader.js'),
                    import('three/examples/jsm/loaders/DRACOLoader.js'),
                ]);
                const dracoLoader = new DRACOLoader();
                dracoLoader.setDecoderPath('/assets/draco/');

                const loader = new GLTFLoader();
                loader.setDRACOLoader(dracoLoader);

                const gltf = await new Promise((resolve, reject) => {
                    loader.load(modelUrl, resolve, undefined, reject);
                }).finally(() => {
                    dracoLoader.dispose();
                });

                const rootModel = gltf.scene;
                const box = new THREE.Box3().setFromObject(rootModel);
                const size = new THREE.Vector3();
                const center = new THREE.Vector3();
                box.getSize(size);
                box.getCenter(center);

                const scale = 2.9 / Math.max(size.x, size.y, size.z, 1);
                rootModel.position.set(-center.x * scale, -center.y * scale, -center.z * scale);
                rootModel.scale.setScalar(scale);

                rootModel.traverse((child) => {
                    if (child.isMesh && child.material) {
                        glbMeshes.push(child);
                    }
                });

                productPivot.add(rootModel);
            } else {
                // Procedural 3D double-sided garment showcase (Front + Back transparent WebP)
                const planeGeo = new THREE.PlaneGeometry(2.45, 3.06);
                const [frontTex, backTex] = await Promise.all([
                    loadTextureCached(defaultFrontUrl),
                    loadTextureCached(defaultBackUrl || defaultFrontUrl),
                ]);

                frontMat = new THREE.MeshStandardMaterial({
                    map: frontTex,
                    transparent: true,
                    alphaTest: 0.08,
                    roughness: 0.55,
                    metalness: 0.08,
                });

                backMat = new THREE.MeshStandardMaterial({
                    map: backTex || frontTex,
                    transparent: true,
                    alphaTest: 0.08,
                    roughness: 0.55,
                    metalness: 0.08,
                });

                const frontPlane = new THREE.Mesh(planeGeo, frontMat);
                frontPlane.position.z = 0.025;

                const backPlane = new THREE.Mesh(planeGeo, backMat);
                backPlane.position.z = -0.025;
                backPlane.rotation.y = Math.PI;

                productPivot.add(frontPlane, backPlane);
            }

            // Real-time variant/color/texture switcher
            onVariantChange3d = async (variant) => {
                const targetColor = new THREE.Color(variant.color);

                gsap.to(accentRimLight.color, {
                    r: targetColor.r,
                    g: targetColor.g,
                    b: targetColor.b,
                    duration: 0.45,
                });
                gsap.to(ringMat.color, {
                    r: targetColor.r,
                    g: targetColor.g,
                    b: targetColor.b,
                    duration: 0.45,
                });

                if (glbMeshes.length > 0) {
                    glbMeshes.forEach((mesh) => {
                        if (mesh.material?.color) {
                            gsap.to(mesh.material.color, {
                                r: targetColor.r,
                                g: targetColor.g,
                                b: targetColor.b,
                                duration: 0.45,
                            });
                        }
                    });
                } else if (frontMat && backMat) {
                    const [nextFront, nextBack] = await Promise.all([
                        loadTextureCached(variant.frontUrl),
                        loadTextureCached(variant.backUrl || variant.frontUrl),
                    ]);

                    if (nextFront) {
                        frontMat.map = nextFront;
                        frontMat.needsUpdate = true;
                    }
                    if (nextBack || nextFront) {
                        backMat.map = nextBack || nextFront;
                        backMat.needsUpdate = true;
                    }
                }

                if (!prefersReducedMotion) {
                    gsap.fromTo(
                        scrollState,
                        { spinPulse: 0.5 },
                        { spinPulse: 0, duration: 0.7, ease: 'power3.out' }
                    );
                }
            };

            const resize = () => {
                const rect = stageCard.getBoundingClientRect();
                const width = Math.max(1, Math.floor(rect.width));
                const height = Math.max(1, Math.floor(rect.height));

                renderer.setPixelRatio(getDpr());
                renderer.setSize(width, height, false);
                camera.aspect = width / height;
                camera.updateProjectionMatrix();
            };

            resize();
            let resizeTimer = null;
            const handleResize = () => {
                window.clearTimeout(resizeTimer);
                resizeTimer = window.setTimeout(resize, 140);
            };
            window.addEventListener('resize', handleResize);
            stageCard.classList.add('is-webgl-ready');

            let isVisible = true;
            let isTabVisible = !document.hidden;
            let isContextLost = false;
            let rafId = null;
            const clock = new THREE.Clock();

            const renderFrame = () => {
                if (isContextLost) {
                    rafId = null;

                    return;
                }

                const elapsed = clock.getElapsedTime();

                productPivot.rotation.y = scrollState.rotationY + scrollState.spinPulse;
                productPivot.rotation.x = scrollState.rotationX;
                productPivot.position.y = prefersReducedMotion ? 0 : Math.sin(elapsed * 1.4) * 0.06;

                haloRing.rotation.z = prefersReducedMotion ? 0 : elapsed * 0.18;
                haloRing.rotation.y = scrollState.rotationY * 0.35;

                camera.position.z += (scrollState.cameraZ - camera.position.z) * 0.12;
                camera.lookAt(0, 0, 0);

                renderer.render(scene, camera);

                if (isVisible && isTabVisible && !isContextLost) {
                    rafId = window.requestAnimationFrame(renderFrame);
                } else {
                    rafId = null;
                }
            };

            const startLoop = () => {
                if (rafId === null && isVisible && isTabVisible && !isContextLost) {
                    rafId = window.requestAnimationFrame(renderFrame);
                }
            };

            const stopLoop = () => {
                if (rafId !== null) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
            };

            const handleContextLost = (event) => {
                event.preventDefault();
                isContextLost = true;
                stopLoop();
                stageCard.classList.remove('is-webgl-ready');
            };

            const handleContextRestored = () => {
                isContextLost = false;
                resize();
                stageCard.classList.add('is-webgl-ready');
                startLoop();
            };

            canvas.addEventListener('webglcontextlost', handleContextLost);
            canvas.addEventListener('webglcontextrestored', handleContextRestored);

            const visibilityObserver = new IntersectionObserver(
                (entries) => {
                    isVisible = Boolean(entries[0]?.isIntersecting);
                    if (isVisible) {
                        startLoop();
                    } else {
                        stopLoop();
                    }
                },
                { threshold: 0.02 }
            );
            visibilityObserver.observe(section);

            const handleVisibilityChange = () => {
                isTabVisible = !document.hidden;
                if (isTabVisible && isVisible) {
                    startLoop();
                } else {
                    stopLoop();
                }
            };
            document.addEventListener('visibilitychange', handleVisibilityChange);

            const disposeResources = () => {
                stopLoop();
                visibilityObserver.disconnect();
                window.clearTimeout(resizeTimer);
                window.removeEventListener('resize', handleResize);
                document.removeEventListener('visibilitychange', handleVisibilityChange);
                canvas.removeEventListener('webglcontextlost', handleContextLost);
                canvas.removeEventListener('webglcontextrestored', handleContextRestored);

                productPivot.traverse((child) => {
                    if (child.isMesh) {
                        child.geometry?.dispose();
                        if (Array.isArray(child.material)) {
                            child.material.forEach((m) => m?.dispose());
                        } else {
                            child.material?.dispose();
                        }
                    }
                });
                textureCache.forEach((promise) => {
                    promise.then((tex) => tex?.dispose());
                });
                textureCache.clear();
                ringGeo.dispose();
                ringMat.dispose();
                envTexture.dispose();
                renderer.dispose();
            };
            window.addEventListener('pagehide', disposeResources, { once: true });

            renderFrame();
        } catch {
            // Keep crisp 2D fallback image visible if WebGL fails.
        }
    };

    const bootObserver = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                bootObserver.disconnect();
                bootThreeScrollytelling();
            }
        },
        { rootMargin: '260px 0px' }
    );
    bootObserver.observe(section);
}