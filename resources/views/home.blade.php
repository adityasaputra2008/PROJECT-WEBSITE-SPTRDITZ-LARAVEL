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


<body data-bg-theme="{{ $backgroundTheme ?? 'abstract-shader' }}">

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
             FLAGSHIP DROP 01 — DARK CINEMATIC 3D SCROLLYTELLING
        ====================================================== -->

        @php
            $flagship = $flagshipProduct ?? $products->first();
            $flagshipFront = $flagship?->image_url ?? asset('assets/products/sptrditz-cyber-chrome-blue-front.webp');
            $flagshipBack = $flagship?->image_back_url ?? asset('assets/products/sptrditz-cyber-chrome-blue-back.webp');
            $flagshipModel = $flagship?->model_3d_url ?? '';
            $flagshipSlug = $flagship?->slug ?? 'sptrditz-cyber-chrome-blue-boxy-tee';
            $flagshipName = $flagship?->name ?? 'SPTRDITZ Cyber Chrome Blue Boxy Tee (Drop 01)';
        @endphp

        <section
            class="scrolly-section"
            data-scrollytelling-3d
            data-model-url="{{ $flagshipModel }}"
            data-front-url="{{ $flagshipFront }}"
            data-back-url="{{ $flagshipBack }}"
        >
            <div class="scrolly-header">
                <div>
                    <p class="scrolly-kicker">
                        <span>DROP 01</span>
                        <span>/</span>
                        <span>3D FLAGSHIP SHOWCASE</span>
                    </p>
                    <h2>ENGINEERED FOR<br>THE NEW UNDERGROUND.</h2>
                </div>

                <p class="scrolly-header-sub">
                    Scroll untuk memutar dan memperbesar detail 3D artikel unggulan Drop 01.
                    Ganti varian warna secara real-time langsung di stage 3D.
                </p>
            </div>

            <div class="scrolly-layout">

                {{-- STICKY 3D CANVAS COLUMN --}}
                <div class="scrolly-sticky-col">
                    <div class="scrolly-stage-card" data-scrolly-stage>
                        <div class="scrolly-stage-hud-top">
                            <span class="scrolly-hud-pill">
                                <span class="scrolly-hud-dot" data-scrolly-hud-dot aria-hidden="true"></span>
                                <span data-scrolly-hud-label>DROP 01 • CYBER CHROME BLUE</span>
                            </span>
                            <span class="scrolly-progress-num" data-scrolly-progress>01 / 04</span>
                        </div>

                        <canvas class="scrolly-canvas" data-scrolly-canvas aria-hidden="true"></canvas>

                        <img
                            class="scrolly-fallback-img"
                            data-scrolly-fallback-img
                            src="{{ $flagshipFront }}"
                            alt="{{ $flagshipName }}"
                            loading="lazy"
                        >

                        {{-- REAL-TIME VARIANT / COLOR SWITCHER --}}
                        <div class="scrolly-variant-dock">
                            <span class="scrolly-variant-label">Variant / Finish</span>
                            <div class="scrolly-variant-buttons" role="group" aria-label="Pilih varian warna 3D">
                                <button
                                    type="button"
                                    class="scrolly-variant-btn is-active"
                                    data-scrolly-variant
                                    data-variant-name="Cyber Chrome Blue"
                                    data-variant-color="#4ea3ff"
                                    data-variant-front="{{ asset('assets/products/sptrditz-cyber-chrome-blue-front.webp') }}"
                                    data-variant-back="{{ asset('assets/products/sptrditz-cyber-chrome-blue-back.webp') }}"
                                    aria-pressed="true"
                                >
                                    <span class="scrolly-swatch" style="background: #4ea3ff;" aria-hidden="true"></span>
                                    <span>Cyber Blue</span>
                                </button>

                                <button
                                    type="button"
                                    class="scrolly-variant-btn"
                                    data-scrolly-variant
                                    data-variant-name="Crimson Sigil"
                                    data-variant-color="#ff3b52"
                                    data-variant-front="{{ asset('assets/products/sptrditz-crimson-sigil-boxy-tee-front.webp') }}"
                                    data-variant-back="{{ asset('assets/products/sptrditz-crimson-sigil-boxy-tee-front.webp') }}"
                                    aria-pressed="false"
                                >
                                    <span class="scrolly-swatch" style="background: #ff3b52;" aria-hidden="true"></span>
                                    <span>Crimson</span>
                                </button>

                                <button
                                    type="button"
                                    class="scrolly-variant-btn"
                                    data-scrolly-variant
                                    data-variant-name="Wired Purple"
                                    data-variant-color="#9b5cff"
                                    data-variant-front="{{ asset('assets/products/sptrditz-wired-for-chaos-boxy-tee-front.webp') }}"
                                    data-variant-back="{{ asset('assets/products/sptrditz-wired-for-chaos-boxy-tee-front.webp') }}"
                                    aria-pressed="false"
                                >
                                    <span class="scrolly-swatch" style="background: #9b5cff;" aria-hidden="true"></span>
                                    <span>Wired Violet</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SCROLL-SYNCED FEATURE HIGHLIGHTS --}}
                <div class="scrolly-steps-col" data-scrolly-steps>

                    <article class="scrolly-step is-active" data-scrolly-step>
                        <span class="scrolly-step-index">01 / SILHOUETTE</span>
                        <h3>Heavyweight 280GSM Boxy Cut</h3>
                        <p>
                            Dirancang dengan siluet drop-shoulder boxy yang tegas, kerah rib padat anti-melar,
                            dan jatuhan kain yang terstruktur untuk proporsi streetwear modern.
                        </p>
                        <div class="scrolly-spec-list">
                            <span class="scrolly-spec-chip">Cotton 280GSM</span>
                            <span class="scrolly-spec-chip">Boxy Fit</span>
                            <span class="scrolly-spec-chip">High-Density Rib</span>
                        </div>
                    </article>

                    <article class="scrolly-step" data-scrolly-step>
                        <span class="scrolly-step-index">02 / FRONT ARTWORK</span>
                        <h3>Metallic Chrome Plastisol</h3>
                        <p>
                            Tipografi cyber-chrome SPTRDITZ dicetak dengan tinta plastisol high-definition
                            berlapis untuk kilau tajam dan ketahanan warna maksimal saat dicuci berulang.
                        </p>
                        <div class="scrolly-spec-list">
                            <span class="scrolly-spec-chip">Chrome Plastisol</span>
                            <span class="scrolly-spec-chip">Sharp Detailing</span>
                            <span class="scrolly-spec-chip">Anti-Crack Ink</span>
                        </div>
                    </article>

                    <article class="scrolly-step" data-scrolly-step>
                        <span class="scrolly-step-index">03 / BACK SIGIL</span>
                        <h3>Vertical Cyber Back Emblem</h3>
                        <p>
                            Putar 180° untuk melihat komposisi sigil vertikal biru metalik di bagian punggung
                            lengkap dengan emblem SD kecil di bawah kerah belakang.
                        </p>
                        <div class="scrolly-spec-list">
                            <span class="scrolly-spec-chip">Full Back Sigil</span>
                            <span class="scrolly-spec-chip">Neck SD Emblem</span>
                            <span class="scrolly-spec-chip">360° Identity</span>
                        </div>
                    </article>

                    <article class="scrolly-step" data-scrolly-step>
                        <span class="scrolly-step-index">04 / DROP 01 ARCHIVE</span>
                        <h3>{{ $flagshipName }}</h3>
                        <p>
                            Produksi terbatas Drop 01 SPTRDITZ COLLECTION. Eksplorasi detail lengkap,
                            pilih ukuran favoritmu, atau lihat seluruh koleksi di Interactive 3D Clothing Rail.
                        </p>
                        <a href="{{ route('products.show', $flagshipSlug) }}" class="scrolly-cta-link">
                            Inspect Flagship Product
                        </a>
                    </article>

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
                        src="{{ asset('assets/images/campaign-image.webp') }}"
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


            <div class="product-grid product-grid--floating" data-floating-grid>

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

                        <x-product-badges :product="$product" style="margin-top: 10px; margin-bottom: 6px;" />

                        <h3>{{ strtoupper($product->name) }}</h3>

                        <div class="price-stack" style="margin-top: 4px;">
                            @if ($product->has_discount)
                                <div class="price-compare-row">
                                    <span class="price-compare">Rp{{ number_format((float) $product->compare_at_price, 0, ',', '.') }}</span>
                                    <span class="price-discount-badge">-{{ $product->discount_percent }}%</span>
                                </div>
                            @endif
                            <p class="price-current" style="margin: 0;">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>
                        </div>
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
                        src="{{ asset('assets/images/about-image.webp') }}"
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
             COLLECTION SPECS — PRODUCT COMPARISON TABLE
        ====================================================== -->

        @php
            $compareProducts = $products
                ->sortByDesc(static fn ($p): int => ($p->tier_label ? 2 : 0) + ($p->image_back_url ? 2 : 0) + ($p->is_new ? 1 : 0))
                ->take(4)
                ->values();

            $resolveSpec = static function ($product, string $type): string {
                $tags = is_array($product->material_tags) ? $product->material_tags : [];
                $joined = strtolower(implode(' ', $tags));

                return match ($type) {
                    'fabric' => str_contains($joined, '280gsm')
                        ? 'Heavyweight Cotton 280GSM'
                        : (str_contains($joined, '240gsm') ? 'Combed Cotton 240GSM' : 'Premium Street Cotton'),
                    'cutting' => str_contains($joined, 'longsleeve') || strtolower((string) $product->category) === 'longsleeves'
                        ? 'Oversized Longsleeve Cut'
                        : 'Boxy Drop-Shoulder Fit',
                    'print' => match (true) {
                        str_contains($joined, 'chrome') => 'Metallic Chrome Plastisol',
                        str_contains($joined, 'metallic') => 'Metallic High-Density Ink',
                        str_contains($joined, 'puff') => 'Embossed 3D Puff Print',
                        str_contains($joined, 'halftone') => 'Halftone Plastisol HD',
                        str_contains($joined, 'cracked') => 'Distressed Cracked Plastisol',
                        default => 'High-Density Plastisol Print',
                    },
                    default => '-',
                };
            };
        @endphp

        @if ($compareProducts->isNotEmpty())
            <section class="compare-section" aria-label="Perbandingan Spesifikasi Produk Unggulan">
                <div class="compare-header">
                    <div>
                        <p class="compare-kicker">SPTRDITZ / COLLECTION SPECS</p>
                        <h2>COMPARE DROP 01.</h2>
                    </div>

                    <p class="compare-sub">
                        Bandingkan bahan gramasi kain, cutting siluet, teknik sablon, hingga ketersediaan stok
                        antar artikel unggulan SPTRDITZ COLLECTION.
                    </p>
                </div>

                <p class="compare-mobile-hint">← Geser tabel ke samping untuk melihat semua produk →</p>

                <div class="compare-table-scroll" tabindex="0">
                    <table class="compare-table">
                        <thead>
                            <tr>
                                <th scope="col" class="compare-col-spec">Specification</th>
                                @foreach ($compareProducts as $item)
                                    <th scope="col" class="compare-prod-head">
                                        <div class="compare-prod-card">
                                            @if ($item->image_url)
                                                <div class="compare-prod-thumb">
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
                                                </div>
                                            @endif
                                            <x-product-badges :product="$item" />
                                            <h3 class="compare-prod-name">{{ $item->name }}</h3>
                                            <div class="price-stack">
                                                @if ($item->has_discount)
                                                    <div class="price-compare-row">
                                                        <span class="price-compare">Rp{{ number_format((float) $item->compare_at_price, 0, ',', '.') }}</span>
                                                        <span class="price-discount-badge">-{{ $item->discount_percent }}%</span>
                                                    </div>
                                                @endif
                                                <span class="price-current">Rp{{ number_format((float) $item->price, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <th scope="row" class="compare-col-spec">Fabric / Bahan</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val compare-val--accent">{{ $resolveSpec($item, 'fabric') }}</td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Cutting / Fit</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val">{{ $resolveSpec($item, 'cutting') }}</td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Teknik Sablon</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val">{{ $resolveSpec($item, 'print') }}</td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Kategori &amp; Warna</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val">
                                        {{ strtoupper((string) ($item->category ?? 'COLLECTION')) }} • {{ $item->color ?? 'Black' }}
                                    </td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Edisi / Kelas</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val">
                                        {{ $item->tier_label ? strtoupper($item->tier_label) : 'Standard Edition' }}
                                    </td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Desain Depan / Belakang</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val {{ $item->image_back_url ? 'compare-val--ok' : '' }}">
                                        {{ $item->image_back_url ? '✓ Full Front & Back' : 'Front Graphic' }}
                                    </td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Preview 3D / Interaktif</th>
                                @foreach ($compareProducts as $item)
                                    <td class="compare-val compare-val--ok">
                                        {{ $item->model_3d_url ? '✓ 3D 360° Model (.glb)' : '✓ 3D Tilt & Flip' }}
                                    </td>
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Status Stok</th>
                                @foreach ($compareProducts as $item)
                                    @if ($item->stock <= 0)
                                        <td class="compare-val compare-val--out">Habis (0)</td>
                                    @elseif ($item->stock <= 5)
                                        <td class="compare-val compare-val--warn">Stok Menipis ({{ $item->stock }})</td>
                                    @else
                                        <td class="compare-val compare-val--ok">Tersedia ({{ $item->stock }})</td>
                                    @endif
                                @endforeach
                            </tr>

                            <tr>
                                <th scope="row" class="compare-col-spec">Aksi</th>
                                @foreach ($compareProducts as $item)
                                    <td>
                                        <a href="{{ route('products.show', ['slug' => $item->slug]) }}" class="compare-cta">
                                            Inspect Product ↗
                                        </a>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <!-- =====================================================
             INSTAGRAM FEED — HORIZONTAL CAROUSEL
        ====================================================== -->

        @php
            $igHandle = (string) config('services.instagram.handle', '@sptrditz');
            $igUrl = (string) config('services.instagram.url', 'https://www.instagram.com/sptrditz/');
            $igPosts = [
                [
                    'image' => asset('assets/images/hero-image.webp'),
                    'caption' => 'Brutalist concrete editorial — Drop 01 is now live.',
                    'contain' => false,
                ],
                [
                    'image' => asset('assets/products/sptrditz-cyber-chrome-blue-front.webp'),
                    'caption' => 'Article 001 • Cyber Chrome Blue Boxy Tee 280GSM.',
                    'contain' => true,
                ],
                [
                    'image' => asset('assets/images/about-image.webp'),
                    'caption' => 'Built from the underground. No trends, just identity.',
                    'contain' => false,
                ],
                [
                    'image' => asset('assets/images/campaign-image.webp'),
                    'caption' => 'Flame Cyber Longsleeve — Lookbook behind the scenes.',
                    'contain' => false,
                ],
                [
                    'image' => asset('assets/images/article-001-frame.webp'),
                    'caption' => 'A new chapter in contemporary youth streetwear.',
                    'contain' => false,
                ],
                [
                    'image' => asset('assets/products/sptrditz-wired-for-chaos-boxy-tee-front.webp'),
                    'caption' => 'Wired For Chaos — Electric Violet edition.',
                    'contain' => true,
                ],
            ];
        @endphp

        <section class="ig-feed-section" data-ig-feed>
            <div class="ig-feed-header">
                <div>
                    <p class="ig-feed-kicker">{{ strtoupper($igHandle) }} • COMMUNITY &amp; ARCHIVE</p>
                    <h2>ON INSTAGRAM.</h2>
                </div>

                <div class="ig-feed-actions">
                    <button type="button" class="ig-nav-btn" data-ig-prev aria-label="Geser feed ke kiri">←</button>
                    <button type="button" class="ig-nav-btn" data-ig-next aria-label="Geser feed ke kanan">→</button>
                    <a
                        href="{{ $igUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ig-follow-btn"
                    >
                        <span>Follow on Instagram</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="ig-carousel-track" data-ig-track aria-label="SPTRDITZ Instagram Feed">
                @foreach ($igPosts as $post)
                    <a
                        href="{{ $igUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ig-card {{ $post['contain'] ? 'ig-card--contain' : '' }}"
                    >
                        <img
                            src="{{ $post['image'] }}"
                            alt="{{ $post['caption'] }}"
                            loading="lazy"
                            draggable="false"
                        >
                        <div class="ig-card-overlay">
                            <span class="ig-card-handle">{{ $igHandle }}</span>
                            <p class="ig-card-caption">{{ $post['caption'] }}</p>
                            <span class="ig-card-cta">View on Instagram ↗</span>
                        </div>
                    </a>
                @endforeach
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