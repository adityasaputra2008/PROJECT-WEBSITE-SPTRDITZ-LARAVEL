import { getAdaptivePixelRatio, isWebGLAvailable, loadThree } from './engine.js';

const VERTEX_SHADER = `
    varying vec2 vUv;
    void main() {
        vUv = uv;
        gl_Position = vec4(position.xy, 0.0, 1.0);
    }
`;

// Lightweight atmospheric brutalist chrome & cyber-blue shader matching SPTRDITZ brand palette
const FRAGMENT_SHADER = `
    precision mediump float;
    uniform float uTime;
    uniform vec2 uResolution;
    uniform vec2 uMouse;
    uniform vec3 uColorBase;
    uniform vec3 uColorMid;
    uniform vec3 uColorAccent;
    uniform float uMistStrength;
    varying vec2 vUv;

    float hash(vec2 p) {
        return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453123);
    }

    float noise(vec2 p) {
        vec2 i = floor(p);
        vec2 f = fract(p);
        vec2 u = f * f * (3.0 - 2.0 * f);
        return mix(
            mix(hash(i + vec2(0.0, 0.0)), hash(i + vec2(1.0, 0.0)), u.x),
            mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), u.x),
            u.y
        );
    }

    float fbm(vec2 p) {
        float value = 0.0;
        float amp = 0.5;
        for (int i = 0; i < 4; i++) {
            value += amp * noise(p);
            p *= 2.02;
            amp *= 0.5;
        }
        return value;
    }

    void main() {
        vec2 uv = vUv;
        float aspect = uResolution.x / max(uResolution.y, 1.0);
        vec2 p = (uv - 0.5) * vec2(aspect, 1.0);

        float t = uTime * 0.14;
        vec2 mouseOffset = uMouse * 0.12;

        float n1 = fbm(p * 2.1 + vec2(t, -t * 0.6) + mouseOffset);
        float n2 = fbm(p * 3.4 - vec2(t * 0.7, t * 0.4) + n1 * 1.1);
        float mist = smoothstep(0.22, 0.88, n2);

        vec3 col = mix(uColorBase, uColorMid, mist * uMistStrength);

        // Glow focal pool around 3D emblem area
        vec2 focal = aspect > 1.05 ? vec2(0.28, 0.02) : vec2(0.0, 0.24);
        float dist = length(p - focal - mouseOffset * 0.45);
        float halo = exp(-dist * 2.55) * (0.55 + 0.45 * n1);
        col += uColorAccent * halo * (0.55 * max(uMistStrength, 0.25));

        // Subtle vignette for strong foreground text readability
        float vignette = smoothstep(1.35, 0.28, length(p));
        col *= mix(0.55, 1.0, vignette);

        gl_FragColor = vec4(col, 1.0);
    }
`;

/**
 * Initialize the Hero 3D Chrome SPTRDITZ Logo & Atmospheric Shader Background.
 */
export async function initHero3d() {
    const heroSection = document.querySelector('[data-hero-3d]');
    if (!heroSection || !isWebGLAvailable()) {
        return;
    }

    const canvas = heroSection.querySelector('[data-hero-3d-canvas]');
    const svgUrl = heroSection.dataset.heroSvgUrl || '/assets/brand/logo-sptrditz.svg';

    if (!canvas) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    try {
        const [THREE, { SVGLoader }, { RoomEnvironment }] = await Promise.all([
            loadThree(),
            import('three/examples/jsm/loaders/SVGLoader.js'),
            import('three/examples/jsm/environments/RoomEnvironment.js'),
        ]);

        const renderer = new THREE.WebGLRenderer({
            canvas,
            antialias: true,
            alpha: false,
            powerPreference: 'high-performance',
        });

        const getDpr = () =>
            window.innerWidth < 768
                ? Math.min(getAdaptivePixelRatio(), 1.5)
                : getAdaptivePixelRatio();

        renderer.setPixelRatio(getDpr());
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.2;
        renderer.outputColorSpace = THREE.SRGBColorSpace;

        // Background atmospheric shader scene (orthographic fullscreen quad)
        const bgScene = new THREE.Scene();
        const bgCamera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);
        const activeTheme = document.body.dataset.bgTheme || 'abstract-shader';
        const themePalettes = {
            'abstract-shader': { base: 0x06070a, mid: 0x242936, accent: 0x1c57ad, mist: 0.74 },
            'clouds-sky': { base: 0x101a2c, mid: 0x45628a, accent: 0x7cb2ec, mist: 0.88 },
            'dark-studio': { base: 0x08090b, mid: 0x23262c, accent: 0x484d57, mist: 0.52 },
            gradient: { base: 0x100a22, mid: 0x1c2b56, accent: 0x18a3d8, mist: 0.82 },
            'solid-minimalist': { base: 0x07080a, mid: 0x0a0b0e, accent: 0x14171f, mist: 0.14 },
        };
        const palette = themePalettes[activeTheme] || themePalettes['abstract-shader'];

        const bgUniforms = {
            uTime: { value: 0 },
            uResolution: { value: new THREE.Vector2(1, 1) },
            uMouse: { value: new THREE.Vector2(0, 0) },
            uColorBase: { value: new THREE.Color(palette.base) },
            uColorMid: { value: new THREE.Color(palette.mid) },
            uColorAccent: { value: new THREE.Color(palette.accent) },
            uMistStrength: { value: palette.mist },
        };

        const bgMaterial = new THREE.ShaderMaterial({
            vertexShader: VERTEX_SHADER,
            fragmentShader: FRAGMENT_SHADER,
            uniforms: bgUniforms,
            depthWrite: false,
            depthTest: false,
        });
        const bgGeometry = new THREE.PlaneGeometry(2, 2);
        const bgMesh = new THREE.Mesh(bgGeometry, bgMaterial);
        bgScene.add(bgMesh);

        // Foreground 3D Chrome Emblem scene
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 100);
        camera.position.set(0, 0, 7.6);

        // Studio reflections environment for true metallic chrome sheen
        const pmremGenerator = new THREE.PMREMGenerator(renderer);
        const roomEnv = new RoomEnvironment();
        const envTexture = pmremGenerator.fromScene(roomEnv, 0.04).texture;
        scene.environment = envTexture;
        roomEnv.dispose();
        pmremGenerator.dispose();

        // Key + Rim studio lights
        const keyLight = new THREE.DirectionalLight(0xffffff, 2.8);
        keyLight.position.set(4, 5, 6);
        scene.add(keyLight);

        const blueRimLight = new THREE.PointLight(0x4ea3ff, 18, 20);
        blueRimLight.position.set(-4.5, 2.5, 4);
        scene.add(blueRimLight);

        const silverFillLight = new THREE.PointLight(0xdce6ff, 10, 18);
        silverFillLight.position.set(4, -3.5, 3);
        scene.add(silverFillLight);

        const logoPivot = new THREE.Group();
        scene.add(logoPivot);

        // Chrome / Metallic physical material
        const chromeMaterial = new THREE.MeshPhysicalMaterial({
            color: new THREE.Color(0xe6edf8),
            metalness: 1.0,
            roughness: 0.09,
            clearcoat: 1.0,
            clearcoatRoughness: 0.06,
            envMapIntensity: 1.6,
            side: THREE.DoubleSide,
        });

        // Load & extrude official vector SVG emblem
        const svgData = await new Promise((resolve, reject) => {
            const loader = new SVGLoader();
            loader.load(svgUrl, resolve, undefined, reject);
        });

        const meshGroup = new THREE.Group();
        const extrudeSettings = {
            depth: 34,
            bevelEnabled: true,
            bevelThickness: 6.5,
            bevelSize: 4.2,
            bevelSegments: 4,
            curveSegments: 12,
        };

        svgData.paths.forEach((path) => {
            const shapes = SVGLoader.createShapes(path);
            shapes.forEach((shape) => {
                const geometry = new THREE.ExtrudeGeometry(shape, extrudeSettings);
                const mesh = new THREE.Mesh(geometry, chromeMaterial);
                meshGroup.add(mesh);
            });
        });

        // Center & normalize scale to fit camera nicely
        const box = new THREE.Box3().setFromObject(meshGroup);
        const size = new THREE.Vector3();
        const center = new THREE.Vector3();
        box.getSize(size);
        box.getCenter(center);

        const maxDim = Math.max(size.x, size.y, size.z, 1);
        const targetScale = 3.25 / maxDim;

        meshGroup.position.set(-center.x, -center.y, -center.z);

        const normalizedContainer = new THREE.Group();
        normalizedContainer.add(meshGroup);
        // Flip Y because SVG Y-axis points downward
        normalizedContainer.scale.set(targetScale, -targetScale, targetScale);
        logoPivot.add(normalizedContainer);

        const positionLogoForViewport = () => {
            const rect = heroSection.getBoundingClientRect();
            const width = Math.max(1, Math.floor(rect.width));
            const height = Math.max(1, Math.floor(rect.height));

            renderer.setPixelRatio(getDpr());
            renderer.setSize(width, height, false);
            bgUniforms.uResolution.value.set(width, height);

            camera.aspect = width / height;
            camera.updateProjectionMatrix();

            if (width > 900) {
                // Frame chrome emblem cleanly in the right half on desktop
                logoPivot.position.set(1.85, 0.05, 0);
                logoPivot.scale.setScalar(1.0);
            } else {
                // Frame chrome emblem cleanly in the upper focal area on mobile
                logoPivot.position.set(0, 1.32, -0.4);
                logoPivot.scale.setScalar(0.76);
            }
        };

        positionLogoForViewport();
        heroSection.classList.add('is-webgl-ready');

        // Smooth pointer tracking
        const pointerTarget = { x: 0, y: 0 };
        const pointerCurrent = { x: 0, y: 0 };

        const handlePointerMove = (event) => {
            const rect = heroSection.getBoundingClientRect();
            const nx = ((event.clientX - rect.left) / Math.max(rect.width, 1)) * 2 - 1;
            const ny = -(((event.clientY - rect.top) / Math.max(rect.height, 1)) * 2 - 1);
            pointerTarget.x = Math.max(-1, Math.min(1, nx));
            pointerTarget.y = Math.max(-1, Math.min(1, ny));
        };

        const handlePointerLeave = () => {
            pointerTarget.x = 0;
            pointerTarget.y = 0;
        };

        heroSection.addEventListener('pointermove', handlePointerMove, { passive: true });
        heroSection.addEventListener('pointerleave', handlePointerLeave);
        let resizeTimer = null;
        const handleResize = () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(positionLogoForViewport, 140);
        };
        window.addEventListener('resize', handleResize);

        // Pause loop automatically when off-screen, tab hidden, or context lost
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

            pointerCurrent.x += (pointerTarget.x - pointerCurrent.x) * 0.07;
            pointerCurrent.y += (pointerTarget.y - pointerCurrent.y) * 0.07;

            bgUniforms.uTime.value = prefersReducedMotion ? 0 : elapsed;
            bgUniforms.uMouse.value.set(pointerCurrent.x, pointerCurrent.y);

            if (prefersReducedMotion) {
                logoPivot.rotation.y = 0.25 + pointerCurrent.x * 0.35;
                logoPivot.rotation.x = -pointerCurrent.y * 0.2;
            } else {
                logoPivot.rotation.y = elapsed * 0.52 + pointerCurrent.x * 0.55;
                logoPivot.rotation.x = Math.sin(elapsed * 0.7) * 0.08 - pointerCurrent.y * 0.32;
                logoPivot.position.y =
                    (window.innerWidth > 900 ? 0.05 : 1.32) + Math.sin(elapsed * 1.35) * 0.1;
            }

            renderer.autoClear = false;
            renderer.clear();
            renderer.render(bgScene, bgCamera);
            renderer.clearDepth();
            renderer.render(scene, camera);

            if (!prefersReducedMotion && isVisible && isTabVisible && !isContextLost) {
                rafId = window.requestAnimationFrame(renderFrame);
            } else {
                rafId = null;
            }
        };

        const startLoop = () => {
            if (rafId === null && isVisible && isTabVisible && !isContextLost) {
                clock.start();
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
            heroSection.classList.remove('is-webgl-ready');
        };

        const handleContextRestored = () => {
            isContextLost = false;
            positionLogoForViewport();
            heroSection.classList.add('is-webgl-ready');
            startLoop();
        };

        canvas.addEventListener('webglcontextlost', handleContextLost);
        canvas.addEventListener('webglcontextrestored', handleContextRestored);

        const observer = new IntersectionObserver(
            (entries) => {
                isVisible = Boolean(entries[0]?.isIntersecting);
                if (isVisible) {
                    startLoop();
                } else {
                    stopLoop();
                }
            },
            { threshold: 0.05 }
        );
        observer.observe(heroSection);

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
            observer.disconnect();
            window.clearTimeout(resizeTimer);
            heroSection.removeEventListener('pointermove', handlePointerMove);
            heroSection.removeEventListener('pointerleave', handlePointerLeave);
            window.removeEventListener('resize', handleResize);
            document.removeEventListener('visibilitychange', handleVisibilityChange);
            canvas.removeEventListener('webglcontextlost', handleContextLost);
            canvas.removeEventListener('webglcontextrestored', handleContextRestored);

            meshGroup.traverse((child) => {
                if (child.isMesh && child.geometry) {
                    child.geometry.dispose();
                }
            });
            bgGeometry.dispose();
            bgMaterial.dispose();
            chromeMaterial.dispose();
            envTexture.dispose();
            renderer.dispose();
        };
        window.addEventListener('pagehide', disposeResources, { once: true });

        // Initial render (and continuous loop if motion is allowed)
        renderFrame();
    } catch {
        // Gracefully keep 2D SVG emblem fallback visible if WebGL/SVG fails.
    }
}