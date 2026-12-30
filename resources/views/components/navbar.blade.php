
{{-- =========================================================
     SPTRDITZ COLLECTION — SHARED NAVBAR
========================================================== --}}

{{-- PAGE TRANSITION PROGRESS & 3D LOADING INDICATOR --}}
<div class="page-transition-bar" data-page-transition-bar aria-hidden="true"></div>
<div class="page-transition-pill" data-page-transition-pill role="status" aria-live="polite">
    <span class="page-transition-spinner" aria-hidden="true"></span>
    <span>Loading Experience</span>
</div>

<header class="navbar">

    {{-- LOGO --}}
    <div class="logo">
        <a
            href="{{ route('home') }}"
            aria-label="SPTRDITZ Home"
        >
            <img
                src="{{ asset('assets/images/logo-sptrditz.png') }}"
                alt="SPTRDITZ"
            >
        </a>
    </div>


    {{-- MAIN NAVIGATION — DESKTOP --}}
    <nav
        class="nav-menu"
        aria-label="Main Navigation"
    >
        <a
            href="{{ route('home') }}"
            @if(request()->routeIs('home')) aria-current="page" @endif
        >
            Home
        </a>

        <a
            href="{{ route('shop') }}"
            @if(request()->routeIs('shop')) aria-current="page" @endif
        >
            Shop
        </a>

        <a
            href="{{ route('collection') }}"
            @if(request()->routeIs('collection')) aria-current="page" @endif
        >
            Collection
        </a>

        <a
            href="{{ route('about') }}"
            @if(request()->routeIs('about')) aria-current="page" @endif
        >
            About
        </a>

        <a
            href="{{ route('contact') }}"
            @if(request()->routeIs('contact')) aria-current="page" @endif
        >
            Contact
        </a>
    </nav>


    {{-- NAVIGATION ACTIONS — DESKTOP --}}
    <div class="nav-actions">
        <a href="{{ route('shop') }}#shop-search">
            Search
        </a>

        <a
            href="{{ route('cart') }}"
            class="nav-cart-trigger"
            data-cart-drawer-open
            @if(request()->routeIs('cart')) aria-current="page" @endif
        >
            <span>Cart</span>
            <span class="nav-cart-badge" data-cart-count>0</span>
        </a>
    </div>


    {{-- MOBILE MENU BUTTON --}}
    <button
        type="button"
        class="mobile-menu-toggle"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="mobile-navigation"
    >
        <span></span>
        <span></span>
        <span></span>
    </button>


    {{-- MOBILE NAVIGATION --}}
    <nav
        class="mobile-navigation"
        id="mobile-navigation"
        aria-label="Mobile Navigation"
        hidden
    >
        <a
            href="{{ route('home') }}"
            @if(request()->routeIs('home')) aria-current="page" @endif
        >
            Home
        </a>

        <a
            href="{{ route('shop') }}"
            @if(request()->routeIs('shop')) aria-current="page" @endif
        >
            Shop
        </a>

        <a
            href="{{ route('collection') }}"
            @if(request()->routeIs('collection')) aria-current="page" @endif
        >
            Collection
        </a>

        <a
            href="{{ route('about') }}"
            @if(request()->routeIs('about')) aria-current="page" @endif
        >
            About
        </a>

        <a
            href="{{ route('contact') }}"
            @if(request()->routeIs('contact')) aria-current="page" @endif
        >
            Contact
        </a>

        <div class="mobile-navigation-actions">
            <a href="{{ route('shop') }}#shop-search">
                Search
            </a>

            <a
                href="{{ route('cart') }}"
                class="nav-cart-trigger"
                data-cart-drawer-open
                @if(request()->routeIs('cart')) aria-current="page" @endif
            >
                <span>Cart</span>
                <span class="nav-cart-badge" data-cart-count>0</span>
            </a>
        </div>
    </nav>

</header>

{{-- =========================================================
     SLIDE-OVER CART DRAWER (SYNCED WITH /cart)
========================================================== --}}
<div
    class="cart-drawer-root"
    data-cart-drawer-root
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-labelledby="cart-drawer-heading"
>
    <div class="cart-drawer-backdrop" data-cart-drawer-backdrop></div>

    <aside class="cart-drawer-panel" data-cart-drawer-panel>
        <div class="cart-drawer-header">
            <div class="cart-drawer-title-wrap">
                <h2 id="cart-drawer-heading" class="cart-drawer-title">YOUR BAG</h2>
                <span class="cart-drawer-count" data-cart-drawer-count>0 ITEMS</span>
            </div>

            <button
                type="button"
                class="cart-drawer-close"
                data-cart-drawer-close
                aria-label="Tutup keranjang"
            >
                ✕ Close
            </button>
        </div>

        <div class="cart-drawer-body">
            <div class="cart-drawer-empty" data-cart-drawer-empty>
                <strong>YOUR BAG IS EMPTY</strong>
                <p>Tambahkan artikel SPTRDITZ favoritmu dari Clothing Rail atau halaman produk.</p>
                <a href="{{ route('collection') }}" class="cart-drawer-empty-cta">
                    Explore Drop 01
                </a>
            </div>

            <div data-cart-drawer-items></div>
        </div>

        <div class="cart-drawer-footer">
            <div class="cart-drawer-summary-row">
                <span>TOTAL</span>
                <span class="cart-drawer-total-price" data-cart-drawer-total>Rp0</span>
            </div>

            <div class="cart-checkout-alert" data-cart-drawer-alert role="alert" hidden></div>

            <div class="cart-drawer-actions">
                <a href="{{ route('cart') }}" class="cart-drawer-btn cart-drawer-btn--secondary">
                    View Cart
                </a>
                <button
                    type="button"
                    class="cart-drawer-btn cart-drawer-btn--primary"
                    data-cart-drawer-checkout
                >
                    Checkout
                </button>
            </div>
        </div>
    </aside>
</div>