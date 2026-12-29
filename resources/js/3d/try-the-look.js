import gsap from 'gsap';
import { addMultipleItemsToCart } from '../cart/cart-drawer.js';

function formatRupiah(amount) {
    return 'Rp' + new Intl.NumberFormat('id-ID').format(Number(amount) || 0);
}

function isSafeUrl(url) {
    return typeof url === 'string' && /^(https?:\/\/|\/|assets\/)/i.test(url.trim());
}

/**
 * Initialize "Try the Look" 3D Perspective Model Carousel & "In This Look" Side Panel.
 */
export function initTryTheLook() {
    const section = document.querySelector('[data-try-the-look]');
    if (!section) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const slides = Array.from(section.querySelectorAll('[data-ttl-slide]'));
    const prevBtn = section.querySelector('[data-ttl-prev]');
    const nextBtn = section.querySelector('[data-ttl-next]');
    const counterEl = section.querySelector('[data-ttl-counter]');
    const panelTitle = section.querySelector('[data-ttl-panel-title]');
    const panelDesc = section.querySelector('[data-ttl-panel-desc]');
    const itemsList = section.querySelector('[data-ttl-items-list]');
    const totalEl = section.querySelector('[data-ttl-total]');
    const addAllBtn = section.querySelector('[data-ttl-add-all]');

    if (slides.length === 0) {
        return;
    }

    const looksData = slides.map((slide) => {
        let products = [];
        try {
            const parsed = JSON.parse(slide.dataset.lookProducts || '[]');
            if (Array.isArray(parsed)) {
                products = parsed;
            }
        } catch {
            products = [];
        }

        return {
            name: slide.dataset.lookName || 'SPTRDITZ Look',
            description: slide.dataset.lookDescription || '',
            products,
        };
    });

    let activeIndex = 0;
    let selectedSizes = new Map();

    const getCircularOffset = (index, active, total) => {
        let offset = index - active;
        const half = Math.floor(total / 2);

        if (offset > half) {
            offset -= total;
        } else if (offset < -half) {
            offset += total;
        }

        return offset;
    };

    const layoutSlides = (animate = true) => {
        const total = slides.length;
        const isCompact = window.innerWidth < 768;
        const xSpacing = isCompact ? 115 : 195;

        slides.forEach((slide, idx) => {
            const offset = getCircularOffset(idx, activeIndex, total);
            const absOffset = Math.abs(offset);
            const isActive = offset === 0;

            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-current', isActive ? 'true' : 'false');

            const props = {
                x: offset * xSpacing,
                z: isActive ? 70 : -150 * Math.min(absOffset, 2),
                scale: isActive ? 1 : Math.max(0.68, 0.84 - (absOffset - 1) * 0.12),
                rotateY: offset * -18,
                opacity: isActive ? 1 : absOffset === 1 ? 0.58 : 0.22,
                zIndex: 20 - absOffset,
            };

            if (!animate || prefersReducedMotion) {
                gsap.set(slide, props);
            } else {
                gsap.to(slide, {
                    ...props,
                    duration: 0.65,
                    ease: 'power3.out',
                    overwrite: 'auto',
                });
            }
        });
    };

    const renderPanel = () => {
        const look = looksData[activeIndex];
        if (!look) {
            return;
        }

        if (counterEl) {
            const cur = String(activeIndex + 1).padStart(2, '0');
            const tot = String(slides.length).padStart(2, '0');
            counterEl.textContent = `${cur} / ${tot}`;
        }

        if (panelTitle) panelTitle.textContent = look.name;
        if (panelDesc) panelDesc.textContent = look.description || 'Curated SPTRDITZ full-body streetwear ensemble.';

        selectedSizes = new Map();
        let bundleTotal = 0;

        if (itemsList) {
            itemsList.replaceChildren();

            look.products.forEach((product) => {
                const price = Number(product.price) || 0;
                bundleTotal += price;
                selectedSizes.set(Number(product.id), 'L');

                const row = document.createElement('div');
                row.className = 'ttl-item-row';

                const thumb = document.createElement('div');
                thumb.className = 'ttl-item-thumb';
                if (isSafeUrl(product.image_url)) {
                    const img = document.createElement('img');
                    img.src = product.image_url;
                    img.alt = product.name || 'Product';
                    img.loading = 'lazy';
                    thumb.appendChild(img);
                }

                const info = document.createElement('div');
                info.className = 'ttl-item-info';

                const link = document.createElement('a');
                link.className = 'ttl-item-name';
                link.textContent = product.name || 'SPTRDITZ Product';
                link.href = isSafeUrl(product.url) ? product.url : '#';

                const priceEl = document.createElement('span');
                priceEl.className = 'ttl-item-price';
                priceEl.textContent = formatRupiah(price);

                info.append(link, priceEl);

                const sizeSelect = document.createElement('select');
                sizeSelect.className = 'ttl-size-select';
                sizeSelect.setAttribute('aria-label', `Ukuran untuk ${product.name}`);
                ['S', 'M', 'L', 'XL'].forEach((sizeOpt) => {
                    const opt = document.createElement('option');
                    opt.value = sizeOpt;
                    opt.textContent = sizeOpt;
                    if (sizeOpt === 'L') {
                        opt.selected = true;
                    }
                    sizeSelect.appendChild(opt);
                });
                sizeSelect.addEventListener('change', () => {
                    selectedSizes.set(Number(product.id), sizeSelect.value);
                });

                row.append(thumb, info, sizeSelect);
                itemsList.appendChild(row);
            });
        }

        if (totalEl) {
            totalEl.textContent = formatRupiah(bundleTotal);
        }

        if (addAllBtn) {
            addAllBtn.disabled = look.products.length === 0;
        }
    };

    const goToSlide = (nextIdx) => {
        const total = slides.length;
        activeIndex = ((nextIdx % total) + total) % total;
        layoutSlides(true);
        renderPanel();
    };

    slides.forEach((slide, idx) => {
        slide.addEventListener('click', () => {
            if (idx !== activeIndex) {
                goToSlide(idx);
            }
        });

        slide.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                goToSlide(idx);
            }
        });
    });

    prevBtn?.addEventListener('click', () => goToSlide(activeIndex - 1));
    nextBtn?.addEventListener('click', () => goToSlide(activeIndex + 1));

    addAllBtn?.addEventListener('click', () => {
        const look = looksData[activeIndex];
        if (!look || look.products.length === 0) {
            return;
        }

        const batch = look.products.map((product) => ({
            productId: Number(product.id),
            productTitle: product.name,
            productCategory: product.category || 'SPTRDITZ COLLECTION',
            productPrice: Number(product.price) || 0,
            productImage: product.image_url || '',
            productDescription: product.description || '',
            size: selectedSizes.get(Number(product.id)) || 'L',
            quantity: 1,
        }));

        addMultipleItemsToCart(batch);
    });

    window.addEventListener('resize', () => layoutSlides(false));

    layoutSlides(false);
    renderPanel();
}