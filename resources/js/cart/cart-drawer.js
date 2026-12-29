import gsap from 'gsap';

const CART_STORAGE_KEY = 'cart';

function formatRupiah(amount) {
    const value = Number(amount) || 0;

    return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
}

export function readCart() {
    try {
        const parsed = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');

        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

export function writeCart(items) {
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
    window.dispatchEvent(new CustomEvent('sptrditz:cart-updated', { detail: { items } }));
}

export function addItemToCart({
    productId,
    productTitle,
    productCategory = 'SPTRDITZ COLLECTION',
    productPrice = 0,
    productImage = '',
    productDescription = '',
    size = 'L',
    quantity = 1,
}) {
    const cart = readCart();
    const safeQty = Math.max(1, Number(quantity) || 1);
    const safeSize = String(size || 'L').trim().toUpperCase();

    const existing = cart.find(
        (item) =>
            Number(item.productId) === Number(productId) &&
            String(item.size).toUpperCase() === safeSize
    );

    if (existing) {
        existing.quantity = Math.max(1, Number(existing.quantity || 0) + safeQty);
    } else {
        cart.push({
            productId: Number(productId),
            productTitle: String(productTitle || 'SPTRDITZ Product'),
            productCategory: String(productCategory || 'SPTRDITZ COLLECTION'),
            productPrice: Number(productPrice) || 0,
            productImage: String(productImage || ''),
            productDescription: String(productDescription || ''),
            size: safeSize,
            quantity: safeQty,
        });
    }

    writeCart(cart);
    window.dispatchEvent(new CustomEvent('sptrditz:cart-open'));
}

export function addMultipleItemsToCart(items = []) {
    if (!Array.isArray(items) || items.length === 0) {
        return;
    }

    const cart = readCart();

    items.forEach((raw) => {
        const productId = Number(raw.productId);
        if (!productId) {
            return;
        }

        const safeQty = Math.max(1, Number(raw.quantity) || 1);
        const safeSize = String(raw.size || 'L').trim().toUpperCase();

        const existing = cart.find(
            (item) =>
                Number(item.productId) === productId &&
                String(item.size).toUpperCase() === safeSize
        );

        if (existing) {
            existing.quantity = Math.max(1, Number(existing.quantity || 0) + safeQty);
        } else {
            cart.push({
                productId,
                productTitle: String(raw.productTitle || 'SPTRDITZ Product'),
                productCategory: String(raw.productCategory || 'SPTRDITZ COLLECTION'),
                productPrice: Number(raw.productPrice) || 0,
                productImage: String(raw.productImage || ''),
                productDescription: String(raw.productDescription || ''),
                size: safeSize,
                quantity: safeQty,
            });
        }
    });

    writeCart(cart);
    window.dispatchEvent(new CustomEvent('sptrditz:cart-open'));
}

export function initCartDrawer() {
    const root = document.querySelector('[data-cart-drawer-root]');
    if (!root) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const backdrop = root.querySelector('[data-cart-drawer-backdrop]');
    const panel = root.querySelector('[data-cart-drawer-panel]');
    const itemsContainer = root.querySelector('[data-cart-drawer-items]');
    const emptyState = root.querySelector('[data-cart-drawer-empty]');
    const countEl = root.querySelector('[data-cart-drawer-count]');
    const totalEl = root.querySelector('[data-cart-drawer-total]');
    const openTriggers = Array.from(document.querySelectorAll('[data-cart-drawer-open]'));
    const closeTriggers = Array.from(root.querySelectorAll('[data-cart-drawer-close]'));
    const drawerCheckoutBtn = root.querySelector('[data-cart-drawer-checkout]');
    const drawerAlertEl = root.querySelector('[data-cart-drawer-alert]');
    const pageCheckoutBtn = document.getElementById('checkout-button');
    const pageAlertEl = document.querySelector('[data-cart-page-alert]');

    const renderAlert = (alertEl, title, messages = []) => {
        if (!alertEl) {
            return;
        }

        if (!title && messages.length === 0) {
            alertEl.hidden = true;
            alertEl.replaceChildren();

            return;
        }

        alertEl.replaceChildren();

        if (title) {
            const strong = document.createElement('strong');
            strong.textContent = title;
            alertEl.appendChild(strong);
        }

        if (messages.length > 0) {
            const list = document.createElement('ul');
            messages.forEach((msg) => {
                const li = document.createElement('li');
                li.textContent = String(msg);
                list.appendChild(li);
            });
            alertEl.appendChild(list);
        }

        alertEl.hidden = false;
    };

    const clearAlerts = () => {
        renderAlert(drawerAlertEl, '');
        renderAlert(pageAlertEl, '');
    };

    const processCheckout = async (buttonEl, alertEl) => {
        clearAlerts();
        const cart = readCart();

        if (cart.length === 0) {
            renderAlert(alertEl, 'Keranjang masih kosong.', [
                'Tambahkan minimal 1 produk sebelum melakukan checkout.',
            ]);

            return;
        }

        const originalLabel = buttonEl?.textContent || 'Checkout';
        if (buttonEl) {
            buttonEl.disabled = true;
            buttonEl.textContent = 'Validating...';
        }

        try {
            const response = await fetch('/api/checkout/whatsapp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    items: cart.map((item) => ({
                        product_id: Number(item.productId),
                        size: String(item.size || 'L').toUpperCase(),
                        quantity: Math.max(1, Number(item.quantity) || 1),
                    })),
                }),
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok || !payload.valid || !payload.whatsapp_url) {
                const errorList = [];

                if (Array.isArray(payload.errors)) {
                    errorList.push(...payload.errors);
                } else if (payload.errors && typeof payload.errors === 'object') {
                    Object.values(payload.errors).forEach((arr) => {
                        if (Array.isArray(arr)) {
                            errorList.push(...arr);
                        }
                    });
                }

                renderAlert(
                    alertEl,
                    payload.message || 'Checkout gagal divalidasi.',
                    errorList.length > 0 ? errorList : ['Periksa kembali ketersediaan produk di keranjang.']
                );

                return;
            }

            const waUrl = String(payload.whatsapp_url);
            if (/^https:\/\/wa\.me\//i.test(waUrl)) {
                const popup = window.open(waUrl, '_blank', 'noopener,noreferrer');
                if (!popup) {
                    window.location.href = waUrl;
                }
            }
        } catch {
            renderAlert(alertEl, 'Gagal terhubung ke server.', [
                'Periksa koneksi internet kamu lalu coba lagi.',
            ]);
        } finally {
            if (buttonEl) {
                buttonEl.disabled = false;
                buttonEl.textContent = originalLabel;
            }
        }
    };

    let isOpen = false;
    let lastTrigger = null;

    const updateBadges = (cart) => {
        const totalQty = cart.reduce((sum, item) => sum + Math.max(0, Number(item.quantity) || 0), 0);

        document.querySelectorAll('.cart-count, #cart-count, [data-cart-count]').forEach((badge) => {
            badge.textContent = String(totalQty);
        });

        if (countEl) {
            countEl.textContent = `${totalQty} ${totalQty === 1 ? 'ITEM' : 'ITEMS'}`;
        }
    };

    const renderDrawer = () => {
        const cart = readCart();
        updateBadges(cart);

        const totalPrice = cart.reduce(
            (sum, item) => sum + (Number(item.productPrice) || 0) * Math.max(1, Number(item.quantity) || 1),
            0
        );

        if (totalEl) {
            totalEl.textContent = formatRupiah(totalPrice);
        }

        if (!itemsContainer || !emptyState) {
            return;
        }

        itemsContainer.replaceChildren();

        if (cart.length === 0) {
            emptyState.hidden = false;

            return;
        }

        emptyState.hidden = true;

        cart.forEach((item, index) => {
            const qty = Math.max(1, Number(item.quantity) || 1);
            const unitPrice = Number(item.productPrice) || 0;
            const lineTotal = unitPrice * qty;

            const card = document.createElement('div');
            card.className = 'cart-drawer-item';

            const thumb = document.createElement('div');
            thumb.className = 'cart-drawer-thumb';
            const rawImage = typeof item.productImage === 'string' ? item.productImage.trim() : '';
            if (rawImage !== '' && /^(https?:\/\/|\/|assets\/)/i.test(rawImage)) {
                const img = document.createElement('img');
                img.src = rawImage;
                img.alt = item.productTitle || 'Product';
                img.loading = 'lazy';
                thumb.appendChild(img);
            }

            const info = document.createElement('div');
            info.className = 'cart-drawer-info';

            const topRow = document.createElement('div');
            topRow.className = 'cart-drawer-item-top';

            const title = document.createElement('h3');
            title.className = 'cart-drawer-item-name';
            title.textContent = item.productTitle || 'SPTRDITZ Product';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'cart-drawer-remove';
            removeBtn.textContent = 'Remove';
            removeBtn.setAttribute('aria-label', `Remove ${title.textContent}`);
            removeBtn.addEventListener('click', () => {
                const next = readCart();
                next.splice(index, 1);
                writeCart(next);
            });

            topRow.append(title, removeBtn);

            const metaRow = document.createElement('div');
            metaRow.className = 'cart-drawer-item-meta';

            const sizePill = document.createElement('span');
            sizePill.className = 'cart-drawer-size-pill';
            sizePill.textContent = `SIZE ${String(item.size || 'L').toUpperCase()}`;

            const unitText = document.createElement('span');
            unitText.textContent = formatRupiah(unitPrice);

            metaRow.append(sizePill, unitText);

            const bottomRow = document.createElement('div');
            bottomRow.className = 'cart-drawer-item-bottom';

            const qtyBox = document.createElement('div');
            qtyBox.className = 'cart-drawer-qty';

            const minusBtn = document.createElement('button');
            minusBtn.type = 'button';
            minusBtn.className = 'cart-drawer-qty-btn';
            minusBtn.textContent = '−';
            minusBtn.setAttribute('aria-label', 'Kurangi jumlah');
            minusBtn.addEventListener('click', () => {
                const next = readCart();
                if (!next[index]) return;
                if (Number(next[index].quantity || 1) <= 1) {
                    next.splice(index, 1);
                } else {
                    next[index].quantity = Number(next[index].quantity) - 1;
                }
                writeCart(next);
            });

            const qtyVal = document.createElement('span');
            qtyVal.className = 'cart-drawer-qty-val';
            qtyVal.textContent = String(qty);

            const plusBtn = document.createElement('button');
            plusBtn.type = 'button';
            plusBtn.className = 'cart-drawer-qty-btn';
            plusBtn.textContent = '+';
            plusBtn.setAttribute('aria-label', 'Tambah jumlah');
            plusBtn.addEventListener('click', () => {
                const next = readCart();
                if (!next[index]) return;
                next[index].quantity = Number(next[index].quantity || 1) + 1;
                writeCart(next);
            });

            qtyBox.append(minusBtn, qtyVal, plusBtn);

            const lineTotalEl = document.createElement('span');
            lineTotalEl.className = 'cart-drawer-line-total';
            lineTotalEl.textContent = formatRupiah(lineTotal);

            bottomRow.append(qtyBox, lineTotalEl);
            info.append(topRow, metaRow, bottomRow);
            card.append(thumb, info);
            itemsContainer.appendChild(card);
        });
    };

    const openDrawer = () => {
        renderDrawer();

        if (isOpen) {
            return;
        }

        isOpen = true;
        lastTrigger = document.activeElement;
        root.classList.add('is-open');
        root.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        if (prefersReducedMotion) {
            gsap.set(backdrop, { opacity: 1 });
            gsap.set(panel, { x: '0%' });
        } else {
            gsap.to(backdrop, { opacity: 1, duration: 0.28, ease: 'power2.out' });
            gsap.to(panel, { x: '0%', duration: 0.38, ease: 'power3.out' });
        }

        closeTriggers[0]?.focus();
    };

    const closeDrawer = () => {
        if (!isOpen) {
            return;
        }

        const finish = () => {
            isOpen = false;
            root.classList.remove('is-open');
            root.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (lastTrigger instanceof HTMLElement) {
                lastTrigger.focus();
            }
        };

        if (prefersReducedMotion) {
            gsap.set(backdrop, { opacity: 0 });
            gsap.set(panel, { x: '100%' });
            finish();

            return;
        }

        gsap.to(backdrop, { opacity: 0, duration: 0.24, ease: 'power2.in' });
        gsap.to(panel, { x: '100%', duration: 0.3, ease: 'power3.in', onComplete: finish });
    };

    openTriggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            // On /cart page itself, allow normal link or still open drawer cleanly
            if (!window.location.pathname.endsWith('/cart')) {
                event.preventDefault();
                openDrawer();
            }
        });
    });

    closeTriggers.forEach((btn) => btn.addEventListener('click', closeDrawer));
    backdrop?.addEventListener('click', closeDrawer);

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen) {
            closeDrawer();
        }
    });

    drawerCheckoutBtn?.addEventListener('click', () => processCheckout(drawerCheckoutBtn, drawerAlertEl));
    pageCheckoutBtn?.addEventListener('click', () => processCheckout(pageCheckoutBtn, pageAlertEl));

    window.addEventListener('sptrditz:cart-updated', () => {
        clearAlerts();
        renderDrawer();
    });
    window.addEventListener('sptrditz:cart-open', openDrawer);
    window.addEventListener('storage', (event) => {
        if (event.key === CART_STORAGE_KEY) {
            renderDrawer();
        }
    });

    window.SPTRDITZ = window.SPTRDITZ || {};
    window.SPTRDITZ.cart = {
        readCart,
        writeCart,
        addItemToCart,
        addMultipleItemsToCart,
        openDrawer,
        closeDrawer,
    };

    renderDrawer();
}