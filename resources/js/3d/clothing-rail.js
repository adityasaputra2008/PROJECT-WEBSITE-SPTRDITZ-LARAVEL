import gsap from 'gsap';
import { addItemToCart } from '../cart/cart-drawer.js';

const DRAG_THRESHOLD_PX = 8;

function formatRupiah(amount) {
    const num = Number(amount) || 0;

    return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
}

/**
 * Initialize the Interactive 3D Clothing Rail on pages containing [data-clothing-rail].
 */
export function initClothingRail() {
    const root = document.querySelector('[data-clothing-rail]');
    if (!root) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const stage = root.querySelector('[data-rail-stage]');
    const viewport = root.querySelector('[data-rail-viewport]');
    const track = root.querySelector('[data-rail-track]');
    const hangers = Array.from(root.querySelectorAll('[data-rail-hanger]'));
    const progressFill = root.querySelector('[data-rail-progress]');
    const prevBtn = root.querySelector('[data-rail-prev]');
    const nextBtn = root.querySelector('[data-rail-next]');
    const modeButtons = Array.from(root.querySelectorAll('[data-rail-mode]'));
    const railWrapper = root.querySelector('[data-rail-view="rail"]');
    const gridWrapper = root.querySelector('[data-rail-view="grid"]');

    // Focus Modal elements
    const modal = document.querySelector('[data-rail-focus-modal]');
    const dialog = modal?.querySelector('[data-rail-focus-dialog]');
    const flipCard = modal?.querySelector('[data-rail-flip-card]');
    const frontImg = modal?.querySelector('[data-rail-front-img]');
    const backImg = modal?.querySelector('[data-rail-back-img]');
    const backFallback = modal?.querySelector('[data-rail-back-fallback]');
    const kickerEl = modal?.querySelector('[data-rail-focus-kicker]');
    const titleEl = modal?.querySelector('[data-rail-focus-title]');
    const priceEl = modal?.querySelector('[data-rail-focus-price]');
    const compareRowEl = modal?.querySelector('[data-rail-focus-compare-row]');
    const compareEl = modal?.querySelector('[data-rail-focus-compare]');
    const badgeEl = modal?.querySelector('[data-rail-focus-badge]');
    const descEl = modal?.querySelector('[data-rail-focus-desc]');
    const tagsWrap = modal?.querySelector('[data-rail-focus-tags-wrap]');
    const tagsContainer = modal?.querySelector('[data-rail-focus-tags]');
    const detailLink = modal?.querySelector('[data-rail-detail-link]');
    const sideButtons = Array.from(modal?.querySelectorAll('[data-rail-side]') || []);
    const closeButtons = Array.from(modal?.querySelectorAll('[data-rail-close]') || []);
    const sizeButtons = Array.from(modal?.querySelectorAll('[data-rail-size]') || []);
    const addToBagBtn = modal?.querySelector('[data-rail-add-to-bag]');

    if (!stage || !viewport || !track) {
        return;
    }

    // Rail physics state
    let currentX = 0;
    let targetX = 0;
    let velocity = 0;
    let swayAngle = 0;
    let isPointerDown = false;
    let pointerStartX = 0;
    let trackStartX = 0;
    let dragDistance = 0;
    let lastPointerX = 0;
    let rafId = null;
    let activeFocusSide = 'front';
    let selectedRailSize = 'L';
    let activeProductPayload = null;
    let lastFocusedElement = null;

    const getMaxScroll = () => Math.max(0, track.scrollWidth - viewport.clientWidth);

    const clampTarget = (value) => {
        const maxScroll = getMaxScroll();

        return Math.max(-maxScroll, Math.min(0, value));
    };

    const updateProgress = () => {
        if (!progressFill) {
            return;
        }

        const maxScroll = getMaxScroll();
        if (maxScroll <= 0) {
            progressFill.style.transform = 'translate3d(0, 0, 0)';

            return;
        }

        const ratio = Math.min(1, Math.max(0, Math.abs(currentX) / maxScroll));
        const maxOffsetPercent = 257; // matches 28% bar width
        progressFill.style.transform = `translate3d(${ratio * maxOffsetPercent}%, 0, 0)`;
    };

    const applySwayToHangers = (angleDeg) => {
        if (prefersReducedMotion) {
            return;
        }

        hangers.forEach((hanger, idx) => {
            if (hanger.dataset.hovering === 'true') {
                return;
            }

            // Slight phase offset per hanger makes the rack feel organic
            const phase = 1 - (idx % 3) * 0.08;
            const zRot = angleDeg * phase;
            const yRot = angleDeg * 0.45 * phase;
            hanger.style.transform = `rotateZ(${zRot.toFixed(2)}deg) rotateY(${yRot.toFixed(2)}deg)`;
        });
    };

    const tick = () => {
        const prevX = currentX;

        if (!isPointerDown) {
            // Apply momentum glide then ease smoothly toward clamped target
            targetX = clampTarget(targetX + velocity);
            velocity *= 0.9;
            if (Math.abs(velocity) < 0.05) {
                velocity = 0;
            }
        }

        currentX += (targetX - currentX) * 0.14;
        const deltaX = currentX - prevX;

        // Pendulum sway opposes horizontal acceleration/velocity
        const desiredSway = Math.max(-13, Math.min(13, -deltaX * 0.65));
        swayAngle += (desiredSway - swayAngle) * 0.16;

        track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;
        applySwayToHangers(swayAngle);
        updateProgress();

        const isSettled =
            !isPointerDown &&
            Math.abs(targetX - currentX) < 0.08 &&
            Math.abs(velocity) < 0.05 &&
            Math.abs(swayAngle) < 0.05;

        if (isSettled) {
            currentX = targetX;
            swayAngle = 0;
            track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;
            applySwayToHangers(0);
            updateProgress();
            rafId = null;

            return;
        }

        rafId = window.requestAnimationFrame(tick);
    };

    const startLoop = () => {
        if (rafId === null) {
            rafId = window.requestAnimationFrame(tick);
        }
    };

    // Pointer Drag (Mouse & Touch)
    const onPointerDown = (event) => {
        if (event.button !== undefined && event.button !== 0) {
            return;
        }

        isPointerDown = true;
        dragDistance = 0;
        pointerStartX = event.clientX;
        lastPointerX = event.clientX;
        trackStartX = targetX;
        velocity = 0;
        stage.classList.add('is-dragging');
        startLoop();
    };

    const onPointerMove = (event) => {
        if (!isPointerDown) {
            return;
        }

        const dxTotal = event.clientX - pointerStartX;
        const dxStep = event.clientX - lastPointerX;
        lastPointerX = event.clientX;
        dragDistance = Math.max(dragDistance, Math.abs(dxTotal));

        targetX = clampTarget(trackStartX + dxTotal);
        velocity = dxStep * 0.65;
        startLoop();
    };

    const onPointerUp = () => {
        if (!isPointerDown) {
            return;
        }

        isPointerDown = false;
        stage.classList.remove('is-dragging');
        startLoop();
    };

    stage.addEventListener('pointerdown', onPointerDown);
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('pointerup', onPointerUp);
    window.addEventListener('pointercancel', onPointerUp);

    // Horizontal wheel support over the rail
    stage.addEventListener(
        'wheel',
        (event) => {
            if (Math.abs(event.deltaX) > Math.abs(event.deltaY) || event.shiftKey) {
                event.preventDefault();
                const delta = Math.abs(event.deltaX) > 0 ? event.deltaX : event.deltaY;
                targetX = clampTarget(targetX - delta * 1.15);
                startLoop();
            }
        },
        { passive: false }
    );

    // Arrow buttons
    const stepSlide = (direction) => {
        const step = Math.max(260, viewport.clientWidth * 0.55);
        targetX = clampTarget(targetX + direction * step);
        startLoop();
    };

    prevBtn?.addEventListener('click', () => stepSlide(1));
    nextBtn?.addEventListener('click', () => stepSlide(-1));

    // Individual Hanger Hover Sway + Neighbor Parting Physics
    hangers.forEach((hanger, index) => {
        hanger.addEventListener('pointerenter', () => {
            if (isPointerDown || prefersReducedMotion) {
                return;
            }

            hanger.dataset.hovering = 'true';
            gsap.to(hanger, {
                y: -8,
                scale: 1.04,
                duration: 0.35,
                ease: 'power2.out',
            });

            // Gently nudge adjacent hangers aside like parting clothes on a real rack
            if (hangers[index - 1]) {
                gsap.to(hangers[index - 1], { x: -10, rotateZ: 2.2, duration: 0.35, ease: 'power2.out' });
            }
            if (hangers[index + 1]) {
                gsap.to(hangers[index + 1], { x: 10, rotateZ: -2.2, duration: 0.35, ease: 'power2.out' });
            }
        });

        hanger.addEventListener('pointermove', (event) => {
            if (isPointerDown || prefersReducedMotion) {
                return;
            }

            const rect = hanger.getBoundingClientRect();
            const relX = (event.clientX - rect.left) / rect.width - 0.5; // -0.5 .. 0.5
            gsap.to(hanger, {
                rotateZ: -relX * 8,
                rotateY: relX * 14,
                duration: 0.28,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        });

        hanger.addEventListener('pointerleave', () => {
            hanger.dataset.hovering = 'false';

            if (prefersReducedMotion) {
                return;
            }

            gsap.to(hanger, {
                y: 0,
                scale: 1,
                rotateZ: 0,
                rotateY: 0,
                duration: 0.65,
                ease: 'elastic.out(1, 0.55)',
            });

            if (hangers[index - 1]) {
                gsap.to(hangers[index - 1], { x: 0, rotateZ: 0, duration: 0.45, ease: 'power2.out' });
            }
            if (hangers[index + 1]) {
                gsap.to(hangers[index + 1], { x: 0, rotateZ: 0, duration: 0.45, ease: 'power2.out' });
            }
        });

        // Click / Enter to lift garment to center focus
        const handleOpen = () => {
            if (dragDistance > DRAG_THRESHOLD_PX) {
                return;
            }

            openFocusStage(hanger);
        };

        hanger.addEventListener('click', handleOpen);
        hanger.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openFocusStage(hanger);
            }
        });
    });

    // Mode Toggle (3D Rail vs Grid View)
    modeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const mode = button.dataset.railMode;
            modeButtons.forEach((b) => b.classList.toggle('is-active', b === button));

            if (railWrapper && gridWrapper) {
                const isRail = mode === 'rail';
                railWrapper.hidden = !isRail;
                gridWrapper.hidden = isRail;
                if (prevBtn) prevBtn.hidden = !isRail;
                if (nextBtn) nextBtn.hidden = !isRail;

                if (isRail) {
                    targetX = clampTarget(targetX);
                    startLoop();
                }
            }
        });
    });

    // =========================================================
    // FOCUS STAGE & 3D FRONT / BACK FLIP
    // =========================================================

    const setFlipSide = (side, animate = true) => {
        activeFocusSide = side;
        sideButtons.forEach((btn) => {
            const isActive = btn.dataset.railSide === side;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-pressed', String(isActive));
        });

        if (!flipCard) {
            return;
        }

        const targetAngle = side === 'back' ? 180 : 0;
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

    const openFocusStage = (hanger) => {
        if (!modal || !dialog) {
            return;
        }

        lastFocusedElement = hanger;

        const productId = Number(hanger.dataset.productId || 0);
        const productStock = Number(hanger.dataset.productStock ?? 1);
        const name = hanger.dataset.productName || '';
        const price = hanger.dataset.productPrice || '0';
        const description = hanger.dataset.productDescription || 'No description available.';
        const category = hanger.dataset.productCategory || 'COLLECTION';
        const color = hanger.dataset.productColor || '';
        const imageFront = hanger.dataset.productImage || '';
        const imageBack = hanger.dataset.productImageBack || '';
        const detailUrl = hanger.dataset.productUrl || '#';
        const articleCode = hanger.dataset.articleCode || 'ART.01';

        let materialTags = [];
        try {
            const parsed = JSON.parse(hanger.dataset.productTags || '[]');
            if (Array.isArray(parsed)) {
                materialTags = parsed;
            }
        } catch {
            materialTags = [];
        }

        if (kickerEl) {
            kickerEl.textContent = [articleCode, category.toUpperCase(), color.toUpperCase()]
                .filter(Boolean)
                .join(' / ');
        }
        if (titleEl) titleEl.textContent = name;
        if (priceEl) priceEl.textContent = formatRupiah(price);
        const comparePrice = Number(hanger.dataset.productComparePrice || 0);
        const discountPct = Number(hanger.dataset.productDiscountPercent || 0);
        if (compareRowEl && compareEl && badgeEl) {
            if (comparePrice > Number(price) && discountPct > 0) {
                compareEl.textContent = formatRupiah(comparePrice);
                badgeEl.textContent = '-' + discountPct + '%';
                compareRowEl.hidden = false;
            } else {
                compareRowEl.hidden = true;
            }
        }
        if (descEl) descEl.textContent = description;
        if (detailLink) detailLink.setAttribute('href', detailUrl);
        if (addToBagBtn) {
            const outOfStock = productStock <= 0;
            addToBagBtn.disabled = outOfStock;
            addToBagBtn.textContent = outOfStock ? 'Stok Habis' : 'Add to Bag';
        }

        activeProductPayload = {
            productId,
            productTitle: name,
            productCategory: category,
            productPrice: Number(price) || 0,
            productImage: imageFront,
            productDescription: description,
        };

        if (frontImg) {
            if (imageFront !== '') {
                frontImg.src = imageFront;
                frontImg.alt = `${name} — Front View`;
                frontImg.hidden = false;
            } else {
                frontImg.removeAttribute('src');
                frontImg.alt = '';
                frontImg.hidden = true;
            }
        }

        if (backImg && backFallback) {
            if (imageBack !== '') {
                backImg.src = imageBack;
                backImg.alt = `${name} — Back View`;
                backImg.hidden = false;
                backFallback.hidden = true;
            } else {
                backImg.removeAttribute('src');
                backImg.hidden = true;
                backFallback.hidden = false;
            }
        }

        if (tagsContainer && tagsWrap) {
            tagsContainer.replaceChildren();
            if (materialTags.length > 0) {
                tagsWrap.hidden = false;
                materialTags.forEach((tag) => {
                    const chip = document.createElement('span');
                    chip.className = 'rail-material-chip';
                    chip.textContent = String(tag);
                    tagsContainer.appendChild(chip);
                });
            } else {
                tagsWrap.hidden = true;
            }
        }

        setFlipSide('front', false);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        if (prefersReducedMotion) {
            gsap.set(modal, { autoAlpha: 1 });
            gsap.set(dialog, { autoAlpha: 1, y: 0, scale: 1 });
        } else {
            gsap.to(modal, { autoAlpha: 1, duration: 0.28, ease: 'power2.out' });
            gsap.fromTo(
                dialog,
                { autoAlpha: 0, y: 36, scale: 0.94 },
                { autoAlpha: 1, y: 0, scale: 1, duration: 0.45, ease: 'power3.out' }
            );
        }

        closeButtons[0]?.focus();
    };

    const closeFocusStage = () => {
        if (!modal || !dialog || !modal.classList.contains('is-open')) {
            return;
        }

        const finishClose = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');

            const isCartDrawerOpen = Boolean(document.querySelector('[data-cart-drawer-root].is-open'));
            if (!isCartDrawerOpen) {
                document.body.style.overflow = '';
                lastFocusedElement?.focus();
            }
        };

        if (prefersReducedMotion) {
            gsap.set(modal, { autoAlpha: 0 });
            finishClose();

            return;
        }

        gsap.to(dialog, {
            autoAlpha: 0,
            y: 22,
            scale: 0.96,
            duration: 0.22,
            ease: 'power2.in',
        });
        gsap.to(modal, {
            autoAlpha: 0,
            duration: 0.24,
            ease: 'power2.in',
            onComplete: finishClose,
        });
    };

    sideButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextSide = btn.dataset.railSide === 'back' ? 'back' : 'front';
            if (nextSide !== activeFocusSide) {
                setFlipSide(nextSide, true);
            }
        });
    });

    sizeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedRailSize = btn.dataset.railSize || 'L';
            sizeButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', String(active));
            });
        });
    });

    addToBagBtn?.addEventListener('click', () => {
        if (!activeProductPayload || !activeProductPayload.productId) {
            return;
        }

        const itemToAdd = {
            ...activeProductPayload,
            size: selectedRailSize,
            quantity: 1,
        };

        closeFocusStage();
        addItemToCart(itemToAdd);
    });

    closeButtons.forEach((btn) => {
        btn.addEventListener('click', closeFocusStage);
    });

    modal?.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeFocusStage();
        }
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal?.classList.contains('is-open')) {
            closeFocusStage();
        }
    });

    window.addEventListener('resize', () => {
        targetX = clampTarget(targetX);
        currentX = clampTarget(currentX);
        track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;
        updateProgress();
    });

    updateProgress();
}