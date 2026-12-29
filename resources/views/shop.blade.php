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
        content="Shop the SPTRDITZ contemporary fashion collection."
    >

    <title>Shop — SPTRDITZ</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <style>

        /* =========================================================
           SHOP SEARCH
        ========================================================== */

        .shop-search-section {
            padding: 0 6vw 70px;
        }

        .shop-search-wrap {
            display: flex;
            align-items: center;

            border-bottom: 1px solid rgba(255, 255, 255, 0.25);

            padding-bottom: 14px;
        }

        .shop-search-label {
            font-size: 11px;
            letter-spacing: 0.16em;
            text-transform: uppercase;

            margin-right: 25px;

            white-space: nowrap;

            opacity: 0.6;
        }

        .shop-search-input {
            width: 100%;

            background: transparent;
            border: none;
            outline: none;

            color: #fff;

            font-family: inherit;
            font-size: 15px;
            letter-spacing: 0.04em;
        }

        .shop-search-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }


        /* =========================================================
           NO RESULTS
        ========================================================== */

        .shop-no-results {
            display: none;

            width: 100%;

            padding: 80px 20px;

            text-align: center;

            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;

            opacity: 0.55;
        }


        /* =========================================================
           PRODUCT PLACEHOLDER
        ========================================================== */

        .shop-product-placeholder {
            width: 100%;
            height: 100%;
            min-height: 420px;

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

        .shop-product-placeholder span {
            display: block;

            font-size: 11px;
            letter-spacing: 0.18em;
            text-transform: uppercase;

            opacity: 0.7;
        }

        .shop-product-placeholder small {
            display: block;

            margin-top: 8px;

            font-size: 9px;
            letter-spacing: 0.14em;
            text-transform: uppercase;

            opacity: 0.35;
        }


        /* =========================================================
           MOBILE
        ========================================================== */

        @media (max-width: 768px) {

            .shop-search-section {
                padding: 0 5vw 50px;
            }

            .shop-search-wrap {
                display: block;
            }

            .shop-search-label {
                display: block;

                margin-right: 0;
                margin-bottom: 12px;
            }

            .shop-search-input {
                font-size: 14px;
            }

            .shop-product-placeholder {
                min-height: 320px;
            }

        }

    </style>

</head>


<body data-bg-theme="{{ $backgroundTheme ?? 'abstract-shader' }}">

{{-- SHARED NAVBAR --}}
@include('components.navbar')

    <main>


        <!-- =====================================================
             SHOP HEADER
        ====================================================== -->

        <section class="shop-page-header">


            <div class="shop-page-label">

                <span>
                    08
                </span>

                <span>
                    SHOP
                </span>

            </div>



            <div class="shop-page-heading">


                <div>

                    <p class="shop-page-eyebrow">
                        SPTRDITZ / COLLECTION
                    </p>

                    <h1>
                        SHOP
                        <br>
                        COLLECTION.
                    </h1>

                </div>



                <p class="shop-page-description">
                    Explore the latest SPTRDITZ collection,
                    built around contemporary fashion,
                    graphics and culture.
                </p>


            </div>


        </section>



        <!-- =====================================================
             SHOP SEARCH
        ====================================================== -->

        <section
            class="shop-search-section"
            id="shop-search"
        >


            <div class="shop-search-wrap">


                <span class="shop-search-label">
                    SEARCH
                </span>


                <input
                    type="search"
                    id="shop-search-input"
                    class="shop-search-input"
                    placeholder="Search products..."
                    autocomplete="off"
                    aria-label="Search products"
                >


            </div>


        </section>



        <!-- =====================================================
             SHOP FILTER
        ====================================================== -->

        <section class="shop-filter-section">


            <div class="shop-filter-header">

                <span>
                    EXPLORE BY CATEGORY
                </span>

                <span id="shop-filter-status">
                    ALL PRODUCTS
                </span>

            </div>



            <div class="shop-filter-list">


                <button
                    type="button"
                    class="shop-filter-item active"
                    data-category="all"
                >
                    ALL
                </button>


                <button
                    type="button"
                    class="shop-filter-item"
                    data-category="t-shirts"
                >
                    T-SHIRTS
                </button>


                <button
                    type="button"
                    class="shop-filter-item"
                    data-category="boxy-tees"
                >
                    BOXY TEES
                </button>


                <button
                    type="button"
                    class="shop-filter-item"
                    data-category="longsleeves"
                >
                    LONGSLEEVES
                </button>


                <button
                    type="button"
                    class="shop-filter-item"
                    data-category="fitted-tees"
                >
                    FITTED TEES
                </button>


                <button
                    type="button"
                    class="shop-filter-item"
                    data-category="workshirts"
                >
                    WORKSHIRTS
                </button>


                <button
                    type="button"
                    class="shop-filter-item"
                    data-category="jeans"
                >
                    JEANS
                </button>


            </div>


        </section>



        <!-- =====================================================
             PRODUCT COLLECTION
        ====================================================== -->

        <!-- =====================================================
             3D DEPTH PRODUCT CAROUSEL (HORIZONTAL PERSPECTIVE)
        ====================================================== -->
        @if ($products->isNotEmpty())
            @php
                $dynamicCategories = $products
                    ->pluck('category')
                    ->filter()
                    ->map(static fn ($c) => \Illuminate\Support\Str::slug((string) $c))
                    ->unique()
                    ->values();
            @endphp

            <section class="shop-3d-section" data-shop-carousel-3d>
                <div class="shop-3d-header">
                    <div>
                        <p class="shop-3d-kicker">SPTRDITZ / 3D PERSPECTIVE SHOWCASE</p>
                        <h2>3D DEPTH ARCHIVE.</h2>
                    </div>

                    <div class="shop-3d-controls-row">
                        <div class="shop-3d-cat-pills" role="group" aria-label="Filter kategori 3D carousel">
                            <button type="button" class="shop-3d-cat-btn is-active" data-shop-3d-cat="all" aria-pressed="true">
                                All
                            </button>
                            <button type="button" class="shop-3d-cat-btn" data-shop-3d-cat="limited" aria-pressed="false">
                                Limited / Drop 01
                            </button>
                            @foreach ($dynamicCategories as $catSlug)
                                <button type="button" class="shop-3d-cat-btn" data-shop-3d-cat="{{ $catSlug }}" aria-pressed="false">
                                    {{ strtoupper(str_replace('-', ' ', $catSlug)) }}
                                </button>
                            @endforeach
                        </div>

                        <button type="button" class="shop-3d-nav-btn" data-shop-3d-prev aria-label="Produk sebelumnya">←</button>
                        <button type="button" class="shop-3d-nav-btn" data-shop-3d-next aria-label="Produk berikutnya">→</button>
                    </div>
                </div>

                <div class="shop-3d-stage" aria-label="3D Depth Product Carousel">
                    @foreach ($products as $product)
                        @php
                            $catSlug = \Illuminate\Support\Str::slug((string) ($product->category ?? 'other'));
                            $tagsArr = is_array($product->material_tags) ? $product->material_tags : [];
                            $isLimited = in_array('drop-01', $tagsArr, true)
                                || str_contains(strtolower($product->name), 'drop 01')
                                || in_array($catSlug, ['accessories', 'footwear', 'limited', 'longsleeves'], true);
                        @endphp

                        <article
                            class="shop-3d-card {{ $loop->first ? 'is-active' : '' }}"
                            tabindex="0"
                            role="button"
                            aria-label="Inspect {{ $product->name }}"
                            data-shop-3d-card
                            data-card-category="{{ $catSlug }}"
                            data-card-limited="{{ $isLimited ? 'true' : 'false' }}"
                            data-product-id="{{ $product->id }}"
                            data-product-stock="{{ (int) $product->stock }}"
                            data-product-name="{{ $product->name }}"
                            data-product-price="{{ (float) $product->price }}"
                            data-product-compare-price="{{ $product->has_discount ? (float) $product->compare_at_price : '' }}"
                            data-product-discount-percent="{{ $product->discount_percent ?? '' }}"
                            data-product-category="{{ $product->category ?? 'SPTRDITZ COLLECTION' }}"
                            data-product-description="{{ $product->description ?? '' }}"
                            data-product-image="{{ $product->image_url ?? '' }}"
                            data-product-image-back="{{ $product->image_back_url ?? '' }}"
                            data-product-url="{{ route('products.show', ['slug' => $product->slug]) }}"
                        >
                            <div class="shop-3d-card-img-wrap">
                                @if ($product->image_url)
                                    <img
                                        src="{{ $product->image_url }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        draggable="false"
                                    >
                                @endif
                            </div>

                            <x-product-badges :product="$product" :compact="true" style="margin-bottom: 8px;" />
                            <span class="shop-3d-card-cat">{{ strtoupper($product->category ?? 'COLLECTION') }}</span>
                            <h3 class="shop-3d-card-title">{{ $product->name }}</h3>
                            <div class="price-stack price-stack--center" style="margin-bottom: 10px;">
                                @if ($product->has_discount)
                                    <div class="price-compare-row">
                                        <span class="price-compare">Rp{{ number_format((float) $product->compare_at_price, 0, ',', '.') }}</span>
                                        <span class="price-discount-badge">-{{ $product->discount_percent }}%</span>
                                    </div>
                                @endif
                                <span class="shop-3d-card-price price-current" style="margin:0;">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</span>
                            </div>
                            <span class="shop-3d-card-cta">Zoom &amp; Inspect</span>
                        </article>
                    @endforeach
                </div>

                <p class="shop-3d-footer-hint">
                    CLICK SIDE ITEM TO BRING FORWARD • CLICK CENTER ITEM TO ZOOM &amp; ADD TO BAG
                </p>
            </section>
        @endif

        <section class="shop-products-section">


            <div class="shop-products-header">


                <div>

                    <span class="shop-products-label">
                        SPTRDITZ COLLECTION
                    </span>


                    <h2 id="shop-products-title">
                        ALL PRODUCTS
                    </h2>

                </div>



                <span
                    class="shop-products-count"
                    id="shop-products-count"
                >
                    08 PRODUCTS
                </span>


            </div>


            <div class="shop-product-grid">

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
                        class="shop-product-card"
                        data-product-id="{{ $product->id }}"
                        data-category="{{ $categorySlug }}"
                    >
                        <div class="shop-product-image">@if ($product->image_url)
    <img
        src="{{ $product->image_url }}"
        alt="{{ $product->name }}"
        loading="lazy"
    >
@else
    <div class="shop-product-placeholder">
        <span>{{ $product->name }}</span>
        <small>SPTRDITZ COLLECTION</small>
    </div>
@endif
                        </div>

                        <div class="shop-product-info">
                            <div>
                                <x-product-badges :product="$product" style="margin-bottom: 6px;" />
                                <h3>{{ $product->name }}</h3>
                                <p>{{ strtoupper($product->category ?? 'SPTRDITZ COLLECTION') }}</p>
                            </div>

                            <div class="price-stack" style="align-items: flex-end;">
                                @if ($product->has_discount)
                                    <div class="price-compare-row">
                                        <span class="price-compare">Rp{{ number_format((float) $product->compare_at_price, 0, ',', '.') }}</span>
                                        <span class="price-discount-badge">-{{ $product->discount_percent }}%</span>
                                    </div>
                                @endif
                                <span class="price-current">
                                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="shop-empty-message">
                        NO PRODUCTS AVAILABLE YET
                    </p>
                @endforelse

            </div>



            <div
                class="shop-no-results"
                id="shop-no-results"
            >
                NO PRODUCTS FOUND
            </div>


        </section>



        <!-- =====================================================
             SHOP CTA
        ====================================================== -->

        <section class="shop-page-cta">


            <div class="shop-page-cta-label">

                <span>
                    SPTRDITZ
                </span>

                <span>
                    CONTEMPORARY FASHION
                </span>

            </div>



            <div class="shop-page-cta-content">

                <h2>
                    FIND YOUR
                    <br>
                    OWN STYLE.
                </h2>


                <p>
                    Discover contemporary pieces designed
                    around fashion, attitude and culture.
                </p>


                <a href="/">
                    BACK TO HOME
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


                        <a
                            href="/shop"
                            aria-current="page"
                        >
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



    <!-- =========================================================
         JAVASCRIPT
    ========================================================== -->

    


    {{-- SHOP 3D ZOOM DETAIL MODAL --}}
    <div
        class="shop-zoom-modal"
        data-shop-zoom-modal
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="shop-zoom-title"
    >
        <div class="shop-zoom-dialog" data-shop-zoom-dialog>
            <button type="button" class="shop-zoom-close" data-shop-zoom-close aria-label="Tutup preview produk">
                ✕ Close
            </button>

            <div class="shop-zoom-gallery">
                <div class="shop-zoom-main-stage">
                    <img src="" alt="" class="shop-zoom-main-img" data-shop-zoom-main-img>
                </div>

                <div class="shop-zoom-thumbs" data-shop-zoom-thumbs aria-label="Pilih sudut gambar"></div>
            </div>

            <div class="shop-zoom-info">
                <span class="shop-zoom-kicker" data-shop-zoom-kicker>COLLECTION • 3D SHOWCASE</span>
                <h2 id="shop-zoom-title" class="shop-zoom-title" data-shop-zoom-title>Product Name</h2>
                <div class="price-stack price-stack--lg">
                    <div class="price-compare-row" data-shop-zoom-compare-row hidden>
                        <span class="price-compare" data-shop-zoom-compare></span>
                        <span class="price-discount-badge" data-shop-zoom-badge></span>
                    </div>
                    <p class="shop-zoom-price price-current" data-shop-zoom-price style="margin:0;">Rp0</p>
                </div>
                <p class="shop-zoom-desc" data-shop-zoom-desc></p>

                <div>
                    <span class="rail-focus-tags-label">Select Size</span>
                    <div class="shop-zoom-sizes" role="group" aria-label="Pilih ukuran produk">
                        <button type="button" class="shop-zoom-size-btn" data-shop-zoom-size="S" aria-pressed="false">S</button>
                        <button type="button" class="shop-zoom-size-btn" data-shop-zoom-size="M" aria-pressed="false">M</button>
                        <button type="button" class="shop-zoom-size-btn is-active" data-shop-zoom-size="L" aria-pressed="true">L</button>
                        <button type="button" class="shop-zoom-size-btn" data-shop-zoom-size="XL" aria-pressed="false">XL</button>
                    </div>
                </div>

                <div class="shop-zoom-actions">
                    <button type="button" class="shop-zoom-add-btn" data-shop-zoom-add>
                        Add to Bag
                    </button>
                    <a href="#" class="shop-zoom-link-btn" data-shop-zoom-link>
                        Full Detail
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>

