<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="SPTRDITZ — Contemporary Youth Fashion."
    >

    <title>SPTRDITZ</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =========================================================
           HOME PRODUCT PLACEHOLDER
        ========================================================== */

        .product-placeholder {
            width: 100%;
            height: 100%;
            min-height: 360px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    rgba(255, 255, 255, 0.045),
                    rgba(255, 255, 255, 0.015)
                );

            border: 1px solid rgba(255, 255, 255, 0.10);

            text-align: center;
            box-sizing: border-box;
        }

        .product-placeholder span {
            display: block;

            font-size: 11px;
            letter-spacing: 0.18em;
            text-transform: uppercase;

            opacity: 0.7;
        }

        .product-placeholder small {
            display: block;

            margin-top: 8px;

            font-size: 9px;
            letter-spacing: 0.14em;
            text-transform: uppercase;

            opacity: 0.35;
        }

        @media (max-width: 768px) {

            .product-placeholder {
                min-height: 300px;
            }

        }
    </style>

</head>


<body>

@include('components.navbar')


    <main>


        <!-- =====================================================
             HERO
        ====================================================== -->

        <section
            class="hero hero-3d"
            data-hero-3d
            data-hero-svg-url="{{ asset('assets/brand/logo-sptrditz.svg') }}"
        >

            {{-- Dynamic Atmospheric Shader & 3D Chrome SPTRDITZ Emblem Canvas --}}
            <div class="hero-3d-canvas-wrap" aria-hidden="true">
                <canvas class="hero-3d-canvas" data-hero-3d-canvas></canvas>
            </div>

            <div class="hero-3d-scrim" aria-hidden="true"></div>

            <div class="hero-content">

                <p class="hero-3d-kicker">
                    <span class="hero-3d-kicker-dot" aria-hidden="true"></span>
                    <span>SPTRDITZ COLLECTION • DROP 01</span>
                </p>

                <h1>
                    CONTEMPORARY YOUTH FASHION
                </h1>

                <p>
                    Modern clothing, graphics and culture
                    for a new generation.
                </p>

                <div class="hero-3d-cta-row">
                    <a
                        href="{{ route('collection') }}"
                        class="hero-button"
                    >
                        EXPLORE COLLECTION
                    </a>

                    <a
                        href="{{ route('shop') }}"
                        class="hero-3d-secondary-btn"
                    >
                        VIEW SHOP
                    </a>
                </div>

            </div>

            <div class="hero-3d-stage-anchor" aria-hidden="true">
                <img
                    class="hero-3d-fallback-emblem"
                    src="{{ asset('assets/brand/logo-sptrditz.svg') }}"
                    alt="SPTRDITZ Chrome Emblem"
                    width="466"
                    height="464"
                    fetchpriority="high"
                >
            </div>

            <span class="hero-3d-hint" aria-hidden="true">
                MOVE CURSOR TO INTERACT • 3D CHROME EMBLEM
            </span>

        </section>



        <!-- =====================================================
             BRAND STATEMENT
        ====================================================== -->

        <section class="brand-statement">

            <div class="brand-statement-label">

                <span>
                    01
                </span>

                <span>
                    BRAND STATEMENT
                </span>

            </div>


            <div class="brand-statement-content">

                <h2>
                    MORE THAN<br>
                    JUST CLOTHES.
                </h2>


                <div class="brand-statement-text">

                    <p>
                        SPTRDITZ explores contemporary fashion through
                        clothing, graphics and visual culture.
                    </p>

                    <p>
                        Built around a modern perspective and a
                        constantly evolving generation.
                    </p>

                </div>

            </div>

        </section>



        <!-- =====================================================
             CATEGORY
        ====================================================== -->

        <section class="category-section">

            <div class="category-header">

                <div class="category-label">

                    <span>
                        02
                    </span>

                    <span>
                        CATEGORY
                    </span>

                </div>


                <p>
                    EXPLORE BY CATEGORY
                </p>

            </div>


            <div class="category-list">

                <button
                    type="button"
                    class="category-item active"
                    data-category="all"
                >
                    ALL
                </button>


                <button
                    type="button"
                    class="category-item"
                    data-category="t-shirts"
                >
                    T-SHIRTS
                </button>


                <button
                    type="button"
                    class="category-item"
                    data-category="boxy-tees"
                >
                    BOXY TEES
                </button>


                <button
                    type="button"
                    class="category-item"
                    data-category="fitted-tees"
                >
                    FITTED TEES
                </button>


                <button
                    type="button"
                    class="category-item"
                    data-category="workshirts"
                >
                    WORKSHIRTS
                </button>


                <button
                    type="button"
                    class="category-item"
                    data-category="jeans"
                >
                    JEANS
                </button>

            </div>

        </section>



        <!-- =====================================================
             CAMPAIGN
        ====================================================== -->

        <section class="campaign-section">

            <div class="campaign-header">

                <div class="campaign-label">

                    <span>
                        03
                    </span>

                    <span>
                        CAMPAIGN
                    </span>

                </div>


                <p>
                    SPTRDITZ VISUAL CAMPAIGN
                </p>

            </div>


            <div class="campaign-content">

                <div class="campaign-image">

                    <img
                        src="{{ asset('assets/images/campaign-image.png') }}"
                        alt="SPTRDITZ Visual Campaign"
                        loading="lazy"
                    >

                </div>


                <div class="campaign-info">

                    <p class="campaign-year">
                        SPTRDITZ / 2026
                    </p>


                    <h2>
                        CONTEMPORARY<br>
                        YOUTH FASHION
                    </h2>


                    <p class="campaign-description">
                        A visual exploration of contemporary fashion,
                        attitude and culture through the SPTRDITZ
                        perspective.
                    </p>


                    <a
                        href="/collection"
                        class="campaign-button"
                    >
                        VIEW COLLECTION
                    </a>

                </div>

            </div>

        </section>



        <!-- =====================================================
             SHOP
        ====================================================== -->

        <section class="shop">

            <div class="shop-section-label">

                <span>
                    04
                </span>

                <span>
                    SHOP
                </span>

            </div>


            <div class="product-grid">

                @forelse ($products as $product)
                    @php
                        $categorySlug = match (strtolower($product->category ?? '')) {
                            't-shirts', 't-shirt', 'tshirt' => 't-shirts',
                            'boxy tees', 'boxy-tees' => 'boxy-tees',
                            'fitted tees', 'fitted-tees' => 'fitted-tees',
                            'workshirts', 'work shirts' => 'workshirts',
                            'jeans' => 'jeans',
                            default => \Illuminate\Support\Str::slug($product->category ?? 'other'),
                        };
                    @endphp

                    <a
                        href="{{ route('products.show', ['slug' => $product->slug]) }}"
                        class="product-card"
                        data-product-id="{{ $product->id }}"
                        data-category="{{ $categorySlug }}"
                    >
                        @if ($product->image)
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="product-placeholder">
                                <span>{{ $product->name }}</span>
                                <small>SPTRDITZ COLLECTION</small>
                            </div>
                        @endif

                        <h3>{{ strtoupper($product->name) }}</h3>

                        <p>
                            Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                        </p>
                    </a>
                @empty
                    <p class="product-empty-message">
                        NO PRODUCTS AVAILABLE YET
                    </p>
                @endforelse

            </div>

        </section>



        <!-- =====================================================
             ABOUT + CULTURE
        ====================================================== -->

        <section class="about-section">

            <div class="about-header">

                <div class="about-label">

                    <span>
                        05
                    </span>

                    <span>
                        ABOUT + CULTURE
                    </span>

                </div>


                <p>
                    SPTRDITZ
                </p>

            </div>


            <div class="about-content">


                <div class="about-image">

                    <img
                        src="{{ asset('assets/images/about-image.png') }}"
                        alt="SPTRDITZ About and Culture"
                        loading="lazy"
                    >

                </div>



                <div class="about-info">

                    <div class="about-brand">

                        <span>
                            SPTRDITZ
                        </span>

                        <span class="about-brand-line"></span>

                    </div>


                    <h2>
                        THE CULTURE<br>
                        BEHIND THE<br>
                        CLOTHING.
                    </h2>


                    <div class="about-description">

                        <p>
                            SPTRDITZ is more than just a clothing brand.
                            It represents a generation that keeps moving,
                            creating, and finding meaning in what they wear.
                        </p>


                        <p>
                            We build not only clothing,
                            but also a culture of perspectives,
                            attitudes, and everyday stories.
                        </p>

                    </div>


                    <div class="about-meta">

                        <span>
                            CULTURE / 2026
                        </span>

                    </div>

                </div>

            </div>

        </section>



        <!-- =====================================================
             CTA
        ====================================================== -->

        <section class="cta-section">

            <div class="cta-label">

                <span>
                    06
                </span>

                <span>
                    CTA
                </span>

            </div>


            <div class="cta-content">

                <p class="cta-small">
                    SPTRDITZ / CONTEMPORARY FASHION
                </p>


                <h2>
                    DEFINE YOUR<br>
                    OWN STYLE.
                </h2>


                <p class="cta-description">
                    Explore the collection and discover a visual
                    language built around contemporary youth culture.
                </p>


                <a
                    href="/collection"
                    class="cta-button"
                >
                    EXPLORE COLLECTION
                </a>

            </div>

        </section>



        <!-- =====================================================
             FOOTER
        ====================================================== -->

        <footer class="footer">

            <div class="footer-top">


                <div class="footer-brand">

                    <img
                        src="{{ asset('assets/images/logo-sptrditz.png') }}"
                        alt="SPTRDITZ"
                        loading="lazy"
                    >

                    <p>
                        CONTEMPORARY YOUTH FASHION
                    </p>

                </div>



                <div class="footer-links">


                    <!-- NAVIGATION -->

                    <div class="footer-column">

                        <span class="footer-title">
                            NAVIGATION
                        </span>


                        <a href="/">
                            Home
                        </a>


                        <a href="/shop">
                            Shop
                        </a>


                        <a href="/collection">
                            Collection
                        </a>


                        <a href="/about">
                            About
                        </a>


                        <a href="/contact">
                            Contact
                        </a>

                    </div>



                    <!-- SOCIAL -->

                    <div class="footer-column">

                        <span class="footer-title">
                            SOCIAL
                        </span>


                        <span>
                            Instagram
                        </span>


                        <span>
                            TikTok
                        </span>


                        <span>
                            WhatsApp
                        </span>

                    </div>



                    <!-- CONTACT -->

                    <div class="footer-column">

                        <span class="footer-title">
                            CONTACT
                        </span>


                        <a href="mailto:info@sptrditz.com">
                            info@sptrditz.com
                        </a>


                        <a href="/contact">
                            Contact Page
                        </a>


                        <span>
                            Indonesia
                        </span>

                    </div>

                </div>

            </div>



            <div class="footer-bottom">

                <span>
                    © 2026 SPTRDITZ
                </span>


                <span>
                    ALL RIGHTS RESERVED
                </span>

            </div>

        </footer>


    </main>

</body>

</html>