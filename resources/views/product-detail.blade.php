<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} | SPTRDITZ COLLECTION</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body data-bg-theme="{{ $backgroundTheme ?? 'abstract-shader' }}">

{{-- SHARED NAVBAR --}}
@include('components.navbar')

@php
    $has3dModel = $product->model_3d_url !== null;
    $materialTags = is_array($product->material_tags) ? array_values($product->material_tags) : [];
@endphp

<!-- PRODUCT DETAIL -->
<main>

    <section
        class="product-detail"
        data-product-id="{{ $product->id }}"
        data-product-stock="{{ (int) $product->stock }}"
        data-product-name="{{ $product->name }}"
        data-product-category="{{ $product->category ?? 'SPTRDITZ COLLECTION' }}"
        data-product-price="{{ $product->price }}"
        data-product-image="{{ $product->image_url ?? '' }}"
        data-product-description="{{ $product->description ?? '' }}"
    >

        <!-- PRODUCT VIEWER (3D / 360° OR 3D TILT + FRONT/BACK FLIP) -->
        <div
            class="product-detail-image"
            data-product-viewer
            data-has-3d="{{ $has3dModel ? 'true' : 'false' }}"
        >
            <div class="pd-viewer-shell">
                <div class="pd-viewer-stage">
                    <div class="pd-viewer-badge">
                        <span class="pd-viewer-badge-dot" aria-hidden="true"></span>
                        <span data-viewer-badge-text>
                            {{ $has3dModel ? '3D 360° • DRAG TO ROTATE • SCROLL TO ZOOM' : '3D TILT • CLICK FRONT / BACK TO FLIP' }}
                        </span>
                    </div>

                    {{-- 3D MODEL VIEWER PANEL (.GLB / .GLTF) --}}
                    @if ($has3dModel)
                        <div class="pd-model-panel" data-viewer-panel="3d" data-product-viewer-3d>
                            <model-viewer
                                class="pd-model-viewer"
                                src="{{ $product->model_3d_url }}"
                                @if ($product->image_url)
                                    poster="{{ $product->image_url }}"
                                @endif
                                alt="{{ $product->name }} 3D Model"
                                loading="lazy"
                                camera-controls
                                auto-rotate
                                auto-rotate-delay="1200"
                                shadow-intensity="1.15"
                                exposure="1.05"
                                environment-image="neutral"
                                interaction-prompt="auto"
                                touch-action="pan-y"
                            ></model-viewer>
                        </div>
                    @endif

                    {{-- 2D FALLBACK: 3D TILT & FRONT/BACK FLIP PANEL --}}
                    <div class="pd-flip-panel" data-viewer-panel="2d" @if ($has3dModel) hidden @endif>
                        <div class="pd-tilt-wrapper" data-viewer-tilt>
                            <div class="pd-flip-card" data-viewer-flip-card>
                                {{-- FRONT FACE --}}
                                <div class="pd-flip-face pd-flip-face--front">
                                    @if ($product->image_url)
                                        <img
                                            src="{{ $product->image_url }}"
                                            alt="{{ $product->name }} — Front View"
                                            id="product-detail-image"
                                        >
                                    @else
                                        <img
                                            alt="{{ $product->name }}"
                                            id="product-detail-image"
                                            style="display: none;"
                                        >
                                    @endif
                                </div>

                                {{-- BACK FACE --}}
                                <div class="pd-flip-face pd-flip-face--back">
                                    @if ($product->image_back_url)
                                        <img
                                            src="{{ $product->image_back_url }}"
                                            alt="{{ $product->name }} — Back View"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="pd-back-empty">
                                            <strong>BACK VIEW COMING SOON</strong>
                                            <small>Foto tampak belakang untuk produk ini belum diunggah.</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- INTERACTIVE CONTROLS --}}
                <div class="pd-viewer-controls">
                    @if ($has3dModel)
                        <div class="pd-control-group" role="group" aria-label="Viewer mode">
                            <button type="button" class="pd-control-btn is-active" data-viewer-mode="3d" aria-pressed="true">
                                3D 360°
                            </button>
                            <button type="button" class="pd-control-btn" data-viewer-mode="2d" aria-pressed="false">
                                2D View
                            </button>
                        </div>

                        <div class="pd-control-group" data-viewer-controls-3d>
                            <button type="button" class="pd-control-btn is-active" data-viewer-autorotate aria-pressed="true">
                                Auto-Rotate
                            </button>
                            <button type="button" class="pd-control-btn" data-viewer-reset-3d>
                                Reset View
                            </button>
                        </div>
                    @endif

                    <div class="pd-viewer-controls" data-viewer-controls-2d @if ($has3dModel) hidden @endif>
                        <div class="pd-control-group" role="group" aria-label="Toggle Front or Back view">
                            <button type="button" class="pd-control-btn is-active" data-viewer-side="front" aria-pressed="true">
                                Front
                            </button>
                            <button type="button" class="pd-control-btn" data-viewer-side="back" aria-pressed="false">
                                Back
                            </button>
                        </div>

                        <button type="button" class="pd-icon-btn" data-viewer-zoom aria-pressed="false">
                            Zoom +
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCT INFORMATION -->
        <div class="product-detail-info">

            <p
                class="product-detail-category"
                id="product-detail-category"
            >
                {{ strtoupper($product->category ?? 'SPTRDITZ COLLECTION') }}
            </p>

            <x-product-badges :product="$product" style="margin-bottom: 12px;" />

            <h1 id="product-detail-title">
                {{ $product->name }}
            </h1>

            <div class="price-stack price-stack--lg" style="margin-bottom: 18px;">
                @if ($product->has_discount)
                    <div class="price-compare-row">
                        <span class="price-compare">
                            Rp{{ number_format((float) $product->compare_at_price, 0, ',', '.') }}
                        </span>
                        <span class="price-discount-badge">
                            -{{ $product->discount_percent }}%
                        </span>
                    </div>
                @endif
                <p
                    class="product-detail-price price-current"
                    id="product-detail-price"
                    style="margin: 0;"
                >
                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                </p>
            </div>

            <div class="product-detail-divider"></div>

            <!-- DESCRIPTION -->
            <p
                class="product-detail-description"
                id="product-detail-description"
            >
                {{ $product->description ?? 'Modern clothing designed for a new generation.' }}
            </p>

            @if (! empty($materialTags))
                <div class="pd-material-tags" aria-label="Material specifications">
                    @foreach ($materialTags as $tag)
                        <span class="pd-material-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            <!-- SIZE -->
            <div class="product-size">

                <p class="size-title">SIZE</p>

                <div class="size-options">

                    <button
                        type="button"
                        class="size-option"
                        data-size="S"
                        aria-pressed="false"
                    >
                        S
                    </button>

                    <button
                        type="button"
                        class="size-option"
                        data-size="M"
                        aria-pressed="false"
                    >
                        M
                    </button>

                    <button
                        type="button"
                        class="size-option"
                        data-size="L"
                        aria-pressed="false"
                    >
                        L
                    </button>

                    <button
                        type="button"
                        class="size-option"
                        data-size="XL"
                        aria-pressed="false"
                    >
                        XL
                    </button>

                </div>

            </div>

            <!-- QUANTITY -->
            <div class="product-quantity">

                <p class="quantity-title">QUANTITY</p>

                <div class="quantity-control">

                    <button
                        type="button"
                        class="quantity-minus"
                        aria-label="Decrease quantity"
                    >
                        -
                    </button>

                    <span class="quantity-value">1</span>

                    <button
                        type="button"
                        class="quantity-plus"
                        aria-label="Increase quantity"
                    >
                        +
                    </button>

                </div>

            </div>

            <!-- ADD TO CART -->
            <button
                type="button"
                class="add-to-cart"
                @disabled($product->stock <= 0)
            >
                {{ $product->stock <= 0 ? 'STOK HABIS' : 'ADD TO CART' }}
            </button>

        </div>

    </section>

</main>

</body>
</html>