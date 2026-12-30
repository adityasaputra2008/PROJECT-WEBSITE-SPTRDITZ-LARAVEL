<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPTRDITZ COLLECTION</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-bg-theme="{{ $backgroundTheme ?? 'abstract-shader' }}">

@include('components.navbar')

<main>

    <section class="collection-page-header">
        <p>SPTRDITZ / COLLECTION</p>

        <h1>DROP 01</h1>

        <p>Drag the chrome rail to browse the archive. Click any garment to inspect Front / Back in 3D.</p>
    </section>

    <section class="rail-section" data-clothing-rail>

        {{-- TOOLBAR --}}
        <div class="rail-toolbar">
            <div class="rail-toolbar-meta">
                <span>SPTRDITZ / INTERACTIVE RAIL</span>
                <span class="rail-count-pill">
                    {{ str_pad((string) $products->count(), 2, '0', STR_PAD_LEFT) }}
                    {{ $products->count() === 1 ? 'ARTICLE' : 'ARTICLES' }}
                </span>
            </div>

            <div class="rail-controls">
                <div class="rail-mode-toggle" role="group" aria-label="View mode">
                    <button type="button" class="rail-mode-btn is-active" data-rail-mode="rail">
                        3D Rail
                    </button>
                    <button type="button" class="rail-mode-btn" data-rail-mode="grid">
                        Grid
                    </button>
                </div>

                @if ($products->isNotEmpty())
                    <button type="button" class="rail-nav-btn" data-rail-prev aria-label="Geser rak ke kiri">
                        ←
                    </button>
                    <button type="button" class="rail-nav-btn" data-rail-next aria-label="Geser rak ke kanan">
                        →
                    </button>
                @endif
            </div>
        </div>

        {{-- INTERACTIVE 3D CLOTHING RAIL VIEW --}}
        <div class="rail-stage-wrapper" data-rail-view="rail">
            @if ($products->isNotEmpty())
                <div class="rail-stage" data-rail-stage>
                    <div class="rail-bar" aria-hidden="true"></div>

                    <div class="rail-viewport" data-rail-viewport>
                        <div class="rail-track" data-rail-track>
                            @foreach ($products as $product)
                                @php
                                    $articleCode = 'ART.' . str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                                    $tags = is_array($product->material_tags) ? array_values($product->material_tags) : [];
                                @endphp

                                <article
                                    class="rail-hanger"
                                    tabindex="0"
                                    role="button"
                                    aria-label="Inspect {{ $product->name }}"
                                    data-rail-hanger
                                    data-article-code="{{ $articleCode }}"
                                    data-product-id="{{ $product->id }}"
                                    data-product-stock="{{ (int) $product->stock }}"
                                    data-product-name="{{ $product->name }}"
                                    data-product-slug="{{ $product->slug }}"
                                    data-product-price="{{ (float) $product->price }}"
                                    data-product-compare-price="{{ $product->has_discount ? (float) $product->compare_at_price : '' }}"
                                    data-product-discount-percent="{{ $product->discount_percent ?? '' }}"
                                    data-product-description="{{ $product->description ?? '' }}"
                                    data-product-category="{{ $product->category ?? 'COLLECTION' }}"
                                    data-product-color="{{ $product->color ?? '' }}"
                                    data-product-image="{{ $product->image_url ?? '' }}"
                                    data-product-image-back="{{ $product->image_back_url ?? '' }}"
                                    data-product-tags='@json($tags)'
                                    data-product-url="{{ route('products.show', $product->slug) }}"
                                >
                                    {{-- Metallic Hanger Hook SVG --}}
                                    <svg class="rail-hook-svg" viewBox="0 0 180 72" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="chromeHook{{ $loop->index }}" x1="0" y1="0" x2="180" y2="72" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#6c717b"/>
                                                <stop offset="45%" stop-color="#f2f5fa"/>
                                                <stop offset="100%" stop-color="#4e535c"/>
                                            </linearGradient>
                                        </defs>
                                        {{-- Hook wrapping chrome bar --}}
                                        <path d="M90 4 C99 4 103 11 100 18 C98 22 90 25 90 32 L90 38" stroke="url(#chromeHook{{ $loop->index }})" stroke-width="4.2" stroke-linecap="round"/>
                                        {{-- Shoulder wings --}}
                                        <path d="M90 36 L20 62 C15 64 17 69 23 69 L157 69 C163 69 165 64 160 62 L90 36 Z" fill="#181a1f" stroke="url(#chromeHook{{ $loop->index }})" stroke-width="2.4" stroke-linejoin="round"/>
                                    </svg>

                                    {{-- Price Tag on Hanger --}}
                                    <div class="rail-price-tag" aria-hidden="true">
                                        <span class="rail-tag-code">{{ $articleCode }}</span>
                                        @if ($product->has_discount)
                                            <div class="rail-tag-compare-row">
                                                <span class="rail-tag-compare">Rp{{ number_format((float) $product->compare_at_price, 0, ',', '.') }}</span>
                                                <span class="rail-tag-off">-{{ $product->discount_percent }}%</span>
                                            </div>
                                        @endif
                                        <span class="rail-tag-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</span>
                                    </div>

                                    {{-- Hanging Garment --}}
                                    <div class="rail-garment-wrap">
                                        @if ($product->image_url)
                                            <img
                                                class="rail-garment-img"
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->name }}"
                                                width="1080"
                                                height="1350"
                                                loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                                draggable="false"
                                            >
                                        @else
                                            <div class="shop-product-placeholder">
                                                <span>{{ $product->name }}</span>
                                                <small>SPTRDITZ COLLECTION</small>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="rail-garment-meta">
                                        <x-product-badges :product="$product" :compact="true" style="margin-bottom: 6px;" />
                                        <h3 class="rail-garment-name">{{ $product->name }}</h3>
                                        <div class="rail-garment-badges">
                                            @if ($product->image_back_url)
                                                <span class="rail-mini-badge is-highlight">Front / Back</span>
                                            @endif
                                            @if ($product->model_3d_url)
                                                <span class="rail-mini-badge is-highlight">3D Model</span>
                                            @endif
                                            @if (! empty($tags))
                                                <span class="rail-mini-badge">{{ $tags[0] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="rail-hint-bar">
                    <span>DRAG / SWIPE RAIL • CLICK GARMENT TO INSPECT</span>
                    <div class="rail-progress-track" aria-hidden="true">
                        <div class="rail-progress-fill" data-rail-progress></div>
                    </div>
                </div>
            @else
                <div class="rail-toolbar">
                    <p class="collection-empty">No products available at the moment.</p>
                </div>
            @endif
        </div>

        {{-- CLASSIC GRID VIEW (TOGGLEABLE) --}}
        <div class="collection-products rail-grid-wrapper" data-rail-view="grid" hidden>
            <div class="collection-product-grid">
                @forelse ($products as $product)
                    <a
                        href="{{ route('products.show', $product->slug) }}"
                        class="collection-product-card"
                    >
                        <div class="collection-product-image">
                            @if ($product->image_url)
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

                        <div class="collection-product-info">
                            <x-product-badges :product="$product" style="margin-bottom: 8px;" />
                            <h3>{{ $product->name }}</h3>
                            <p>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @empty
                    <p class="collection-empty">No products available at the moment.</p>
                @endforelse
            </div>
        </div>

    </section>

    {{-- TRY THE LOOK — 3D PERSPECTIVE MODEL CAROUSEL --}}
    @if (isset($looks) && $looks->isNotEmpty())
        <section class="ttl-section" data-try-the-look>
            <div class="ttl-header">
                <div>
                    <p class="ttl-kicker">SPTRDITZ / CURATED STYLING</p>
                    <h2>TRY THE LOOK.</h2>
                </div>

                <div class="ttl-nav-group">
                    <span class="ttl-counter" data-ttl-counter>01 / {{ str_pad((string) $looks->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" class="ttl-nav-btn" data-ttl-prev aria-label="Look sebelumnya">←</button>
                    <button type="button" class="ttl-nav-btn" data-ttl-next aria-label="Look berikutnya">→</button>
                </div>
            </div>

            <div class="ttl-layout">
                {{-- 3D DEPTH CAROUSEL --}}
                <div class="ttl-carousel-stage" aria-label="Carousel Model Try the Look">
                    @foreach ($looks as $look)
                        @php
                            $lookProductsPayload = $look->products->map(static fn ($item): array => [
                                'id' => $item->id,
                                'name' => $item->name,
                                'slug' => $item->slug,
                                'price' => (float) $item->price,
                                'category' => $item->category ?? 'SPTRDITZ COLLECTION',
                                'description' => $item->description ?? '',
                                'image_url' => $item->image_url ?? '',
                                'url' => route('products.show', $item->slug),
                            ])->values()->all();
                        @endphp

                        <article
                            class="ttl-slide {{ $loop->first ? 'is-active' : '' }}"
                            tabindex="0"
                            role="button"
                            aria-label="Pilih {{ $look->name }}"
                            data-ttl-slide
                            data-look-name="{{ $look->name }}"
                            data-look-description="{{ $look->description ?? '' }}"
                            data-look-products='@json($lookProductsPayload)'
                        >
                            @if ($look->model_image_url)
                                <img
                                    src="{{ $look->model_image_url }}"
                                    alt="{{ $look->name }}"
                                    loading="lazy"
                                    draggable="false"
                                >
                            @endif
                            <div class="ttl-slide-caption">
                                <span class="ttl-slide-code">LOOK {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="ttl-slide-name">{{ $look->name }}</h3>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- IN THIS LOOK SIDE PANEL --}}
                <aside class="ttl-panel" aria-live="polite">
                    <span class="ttl-panel-kicker">IN THIS LOOK</span>
                    <h3 class="ttl-panel-title" data-ttl-panel-title>{{ $looks->first()->name }}</h3>
                    <p class="ttl-panel-desc" data-ttl-panel-desc>{{ $looks->first()->description }}</p>

                    <div class="ttl-items-list" data-ttl-items-list></div>

                    <div class="ttl-panel-footer">
                        <div class="ttl-total-row">
                            <span>BUNDLE TOTAL</span>
                            <span class="ttl-total-price" data-ttl-total>Rp0</span>
                        </div>

                        <button type="button" class="ttl-add-all-btn" data-ttl-add-all>
                            Add Entire Look to Cart
                        </button>
                    </div>
                </aside>
            </div>
        </section>
    @endif

    <section class="collection-page-cta">

        <p>SPTRDITZ / CONTEMPORARY FASHION</p>

        <h2>
            EXPLORE<br>
            THE COLLECTION.
        </h2>

        <a href="{{ route('shop') }}" class="collection-cta-button">
            VIEW SHOP
        </a>

    </section>

</main>

{{-- 3D CLICK-TO-FOCUS GARMENT INSPECTION MODAL --}}
<div
    class="rail-focus-modal"
    data-rail-focus-modal
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-labelledby="rail-focus-title"
>
    <div class="rail-focus-dialog" data-rail-focus-dialog>
        <button type="button" class="rail-focus-close" data-rail-close aria-label="Tutup dan kembali ke rak">
            ✕ Close
        </button>

        {{-- 3D Flip Stage --}}
        <div class="rail-focus-stage">
            <div class="rail-flip-scene">
                <div class="rail-flip-card" data-rail-flip-card>
                    <div class="rail-flip-face rail-flip-face--front">
                        <img src="" alt="" data-rail-front-img>
                    </div>

                    <div class="rail-flip-face rail-flip-face--back">
                        <img src="" alt="" data-rail-back-img hidden>
                        <div class="rail-back-fallback" data-rail-back-fallback hidden>
                            <strong>BACK VIEW COMING SOON</strong>
                            <small>Tampak belakang untuk artikel ini sedang dalam tahap finalisasi aset.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rail-side-controls" role="group" aria-label="Toggle Front or Back view">
                <button type="button" class="rail-side-btn is-active" data-rail-side="front" aria-pressed="true">
                    Front
                </button>
                <button type="button" class="rail-side-btn" data-rail-side="back" aria-pressed="false">
                    Back
                </button>
            </div>
        </div>

        {{-- Product Details --}}
        <div class="rail-focus-details">
            <span class="rail-focus-kicker" data-rail-focus-kicker>ART.01 / BOXY-TEES</span>
            <h2 id="rail-focus-title" class="rail-focus-title" data-rail-focus-title>Product Name</h2>
            <div class="price-stack price-stack--lg">
                <div class="price-compare-row" data-rail-focus-compare-row hidden>
                    <span class="price-compare" data-rail-focus-compare></span>
                    <span class="price-discount-badge" data-rail-focus-badge></span>
                </div>
                <p class="rail-focus-price price-current" data-rail-focus-price style="margin:0;">Rp0</p>
            </div>
            <p class="rail-focus-desc" data-rail-focus-desc></p>

            <div data-rail-focus-tags-wrap>
                <span class="rail-focus-tags-label">Material &amp; Specs</span>
                <div class="rail-focus-tags" data-rail-focus-tags></div>
            </div>

            <div class="rail-focus-sizes">
                <span class="rail-focus-tags-label">Select Size</span>
                <div class="rail-size-options" role="group" aria-label="Pilih ukuran">
                    <button type="button" class="rail-size-btn" data-rail-size="S" aria-pressed="false">S</button>
                    <button type="button" class="rail-size-btn" data-rail-size="M" aria-pressed="false">M</button>
                    <button type="button" class="rail-size-btn is-active" data-rail-size="L" aria-pressed="true">L</button>
                    <button type="button" class="rail-size-btn" data-rail-size="XL" aria-pressed="false">XL</button>
                </div>
            </div>

            <div class="rail-focus-actions">
                <button type="button" class="rail-focus-cta" data-rail-add-to-bag>
                    Add to Bag
                </button>
                <a href="#" class="rail-focus-secondary" data-rail-detail-link>
                    View Full Detail
                </a>
                <button type="button" class="rail-focus-secondary" data-rail-close>
                    Back to Rail
                </button>
            </div>
        </div>
    </div>
</div>

</body>
</html>