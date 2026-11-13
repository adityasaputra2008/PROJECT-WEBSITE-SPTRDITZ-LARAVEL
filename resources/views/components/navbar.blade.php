
{{-- =========================================================
     SPTRDITZ COLLECTION — SHARED NAVBAR
========================================================== --}}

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
            @if(request()->routeIs('cart')) aria-current="page" @endif
        >
            Cart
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
                @if(request()->routeIs('cart')) aria-current="page" @endif
            >
                Cart
            </a>
        </div>
    </nav>

</header>
