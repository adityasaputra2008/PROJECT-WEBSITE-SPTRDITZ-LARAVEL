import gsap from 'gsap';
import { addItemToCart } from '../cart/cart-drawer.js';

function formatRupiah(amount) {
    return 'Rp' + new Intl.NumberFormat('id-ID').format(Number(amount) || 0);
}

function isSafeUrl(url) {
    return typeof url === 'string' && /^(https?:\/\/|\/|assets\/)/i.test(url.trim());
}

/**
 * Initialize Shop 3D Depth Product Carousel & Click-to-Zoom Detail Modal.
 */
export function initShopCarousel3d() {
    const section = document.querySelector('[data-shop-carousel-3d]');
    if (!section) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const allCards = Array.from(section.querySelectorAll('[data-shop-3d-card]'));
    const catButtons = Array.from(section.querySelectorAll('[data-shop-3d-cat]'));
    const prevBtn = section.querySelector('[data-shop-3d-prev]');
    const nextBtn = section.querySelector('[data-shop-3d-next]');

    // Zoom modal elements
    const modal = document.querySelector('[data-shop-zoom-modal]');
    const dialog = modal?.querySelector('[data-shop-zoom-dialog]');
    const mainImg = modal?.querySelector('[data-shop-zoom-main-img]');
    const thumbsWrap = modal?.querySelector('[data-shop-zoom-thumbs]');
    const kickerEl = modal?.querySelector('[data-shop-zoom-kicker]');
    const titleEl = modal?.querySelector('[data-shop-zoom-title]');
    const priceEl = modal?.querySelector('[data-shop-zoom-price]');
    const compareRowEl = modal?.querySelector('[data-shop-zoom-compare-row]');
    const compareEl = modal?.querySelector('[data-shop-zoom-compare]');
    const badgeEl = modal?.querySelector('[data-shop-zoom-badge]');
    const descEl = modal?.querySelector('[data-shop-zoom-desc]');
    const sizeButtons = Array.from(modal?.querySelectorAll('[data-shop-zoom-size]') || []);
    const addBtn = modal?.querySelector('[data-shop-zoom-add]');
    const detailLink = modal?.querySelector('[data-shop-zoom-link]');
    const closeButtons = Array.from(modal?.querySelectorAll('[data-shop-zoom-close]') || []);

    if (allCards.length === 0) {
        return;
    }

    let visibleCards = [...allCards];
    let activeIndex = 0;
    let selectedSize = 'L';
    let activeProduct = null;
    let lastTrigger = null;

    const getCircularOffset = (index, active, total) => {
        let offset = index - active;
        const half = Math.floor(total / 2);
        if (offset > half) offset -= total;
        else if (offset < -half) offset += total;

        return offset;
    };

    const layoutCards = (animate = true) => {
        const total = visibleCards.length;
        if (total === 0) {
            return;
        }

        const isCompact = window.innerWidth < 768;
        const spacing = isCompact ? 130 : 215;

        visibleCards.forEach((card, idx) => {
            const offset = getCircularOffset(idx, activeIndex, total);
            const absOffset = Math.abs(offset);
            const isActive = offset === 0;
            const isFar = absOffset > 2;

            card.classList.toggle('is-active', isActive);
            card.setAttribute('aria-current', isActive ? 'true' : 'false');

            const props = {
                x: offset * spacing,
                z: isActive ? 80 : -135 * Math.min(absOffset, 2),
                scale: isActive ? 1 : Math.max(0.64, 0.82 - (absOffset - 1) * 0.14),
                rotateY: offset * -22,
                opacity: isFar ? 0 : isActive ? 1 : absOffset === 1 ? 0.62 : 0.28,
                zIndex: 30 - absOffset,
                pointerEvents: isFar ? 'none' : 'auto',
            };

            if (!animate || prefersReducedMotion) {
                gsap.set(card, props);
            } else {
                gsap.to(card, {
                    ...props,
                    duration: 0.6,
                    ease: 'power3.out',
                    overwrite: 'auto',
                });
            }
        });
    };

    const filterCategory = (category) => {
        catButtons.forEach((btn) => {
            const active = btn.dataset.shop3dCat === category;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', String(active));
        });

        visibleCards = [];
        allCards.forEach((card) => {
            const cardCat = (card.dataset.cardCategory || '').toLowerCase();
            const isLimited = card.dataset.cardLimited === 'true';
            const matches =
                category === 'all' ||
                (category === 'limited' && isLimited) ||
                cardCat === category;

            card.hidden = !matches;
            if (matches) {
                visibleCards.push(card);
            }
        });

        activeIndex = 0;
        layoutCards(true);
    };

    const goTo = (nextIdx) => {
        const total = visibleCards.length;
        if (total === 0) return;
        activeIndex = ((nextIdx % total) + total) % total;
        layoutCards(true);
    };

    const openZoomModal = (card) => {
        if (!modal || !dialog) return;

        lastTrigger = card;
        const productId = Number(card.dataset.productId || 0);
        const productStock = Number(card.dataset.productStock ?? 1);
        const name = card.dataset.productName || 'SPTRDITZ Product';
        const price = Number(card.dataset.productPrice || 0);
        const category = card.dataset.productCategory || 'COLLECTION';
        const description = card.dataset.productDescription || '';
        const imageFront = card.dataset.productImage || '';
        const imageBack = card.dataset.productImageBack || '';
        const detailUrl = card.dataset.productUrl || '#';

        activeProduct = {
            productId,
            productTitle: name,
            productCategory: category,
            productPrice: price,
            productImage: imageFront,
            productDescription: description,
        };

        if (kickerEl) kickerEl.textContent = `${category.toUpperCase()} • 3D SHOWCASE`;
        if (titleEl) titleEl.textContent = name;
        if (priceEl) priceEl.textContent = formatRupiah(price);
        const comparePrice = Number(card.dataset.productComparePrice || 0);
        const discountPct = Number(card.dataset.productDiscountPercent || 0);
        if (compareRowEl && compareEl && badgeEl) {
            if (comparePrice > price && discountPct > 0) {
                compareEl.textContent = formatRupiah(comparePrice);
                badgeEl.textContent = '-' + discountPct + '%';
                compareRowEl.hidden = false;
            } else {
                compareRowEl.hidden = true;
            }
        }
        if (descEl) descEl.textContent = description || 'Contemporary SPTRDITZ streetwear piece.';
        if (addBtn) {
            const outOfStock = productStock <= 0;
            addBtn.disabled = outOfStock;
            addBtn.textContent = outOfStock ? 'Stok Habis' : 'Add to Bag';
        }
        if (detailLink && isSafeUrl(detailUrl)) {
            detailLink.href = detailUrl;
        }

        // Build angle thumbnails (Front, Back if available, and Close-Up Detail)
        const angles = [];
        if (isSafeUrl(imageFront)) {
            angles.push({ label: 'Front', src: imageFront, closeup: false });
        }
        if (isSafeUrl(imageBack)) {
            angles.push({ label: 'Back', src: imageBack, closeup: false });
        }
        if (isSafeUrl(imageFront)) {
            angles.push({ label: 'Detail', src: imageFront, closeup: true });
        }

        const setAngle = (angle, activeBtn) => {
            if (mainImg && isSafeUrl(angle.src)) {
                mainImg.src = angle.src;
                mainImg.alt = `${name} — ${angle.label}`;
                mainImg.classList.toggle('is-closeup', Boolean(angle.closeup));
            }
            thumbsWrap?.querySelectorAll('.shop-zoom-thumb-btn').forEach((b) => {
                b.classList.toggle('is-active', b === activeBtn);
            });
        };

        if (thumbsWrap) {
            thumbsWrap.replaceChildren();
            angles.forEach((angle, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `shop-zoom-thumb-btn${idx === 0 ? ' is-active' : ''}`;

                const img = document.createElement('img');
                img.src = angle.src;
                img.alt = angle.label;
                img.loading = 'lazy';

                const lbl = document.createElement('span');
                lbl.textContent = angle.label;

                btn.append(img, lbl);
                btn.addEventListener('click', () => setAngle(angle, btn));
                thumbsWrap.appendChild(btn);

                if (idx === 0) {
                    setAngle(angle, btn);
                }
            });
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        if (prefersReducedMotion) {
            gsap.set(modal, { autoAlpha: 1 });
            gsap.set(dialog, { autoAlpha: 1, scale: 1, y: 0 });
        } else {
            gsap.to(modal, { autoAlpha: 1, duration: 0.26, ease: 'power2.out' });
            gsap.fromTo(
                dialog,
                { autoAlpha: 0, scale: 0.92, y: 30 },
                { autoAlpha: 1, scale: 1, y: 0, duration: 0.42, ease: 'power3.out' }
            );
        }

        closeButtons[0]?.focus();
    };

    const closeZoomModal = () => {
        if (!modal || !dialog || !modal.classList.contains('is-open')) {
            return;
        }

        const finish = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');

            const isCartOpen = Boolean(document.querySelector('[data-cart-drawer-root].is-open'));
            if (!isCartOpen) {
                document.body.style.overflow = '';
                if (lastTrigger instanceof HTMLElement) {
                    lastTrigger.focus();
                }
            }
        };

        if (prefersReducedMotion) {
            gsap.set(modal, { autoAlpha: 0 });
            finish();

            return;
        }

        gsap.to(dialog, { autoAlpha: 0, scale: 0.95, y: 18, duration: 0.2, ease: 'power2.in' });
        gsap.to(modal, { autoAlpha: 0, duration: 0.22, ease: 'power2.in', onComplete: finish });
    };

    allCards.forEach((card) => {
        const handleSelect = () => {
            const idx = visibleCards.indexOf(card);
            if (idx === -1) return;

            if (idx !== activeIndex) {
                goTo(idx);
            } else {
                openZoomModal(card);
            }
        };

        card.addEventListener('click', handleSelect);
        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                handleSelect();
            }
        });
    });

    catButtons.forEach((btn) => {
        btn.addEventListener('click', () => filterCategory(btn.dataset.shop3dCat || 'all'));
    });

    prevBtn?.addEventListener('click', () => goTo(activeIndex - 1));
    nextBtn?.addEventListener('click', () => goTo(activeIndex + 1));

    sizeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedSize = btn.dataset.shopZoomSize || 'L';
            sizeButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', String(active));
            });
        });
    });

    addBtn?.addEventListener('click', () => {
        if (!activeProduct || !activeProduct.productId) return;

        const payload = {
            ...activeProduct,
            size: selectedSize,
            quantity: 1,
        };

        closeZoomModal();
        addItemToCart(payload);
    });

    closeButtons.forEach((btn) => btn.addEventListener('click', closeZoomModal));
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) closeZoomModal();
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal?.classList.contains('is-open')) {
            closeZoomModal();
        }
    });

    window.addEventListener('resize', () => layoutCards(false));

    layoutCards(false);
}