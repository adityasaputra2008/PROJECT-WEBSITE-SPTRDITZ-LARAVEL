<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} | SPTRDITZ COLLECTION</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

 {{-- SHARED NAVBAR --}}
@include('components.navbar')

    <!-- PRODUCT DETAIL -->
    <main>

        <section
            class="product-detail"
            data-product-id="{{ $product->id }}"
            data-product-name="{{ $product->name }}"
            data-product-category="{{ $product->category ?? 'SPTRDITZ COLLECTION' }}"
            data-product-price="{{ $product->price }}"
            data-product-image="{{ $product->image_url ?? '' }}"
            data-product-description="{{ $product->description ?? '' }}"
        >

            <!-- PRODUCT IMAGE -->
<div class="product-detail-image">

    @if ($product->image_url)
        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            id="product-detail-image"
        >
    @else
        <img
            src=""
            alt="{{ $product->name }}"
            id="product-detail-image"
            style="display: none;"
        >
    @endif

</div>

            <!-- PRODUCT INFORMATION -->
            <div class="product-detail-info">

                <p
                    class="product-detail-category"
                    id="product-detail-category"
                >
                    {{ strtoupper($product->category ?? 'SPTRDITZ COLLECTION') }}
                </p>

                <h1 id="product-detail-title">
                    {{ $product->name }}
                </h1>

                <p
                    class="product-detail-price"
                    id="product-detail-price"
                >
                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                </p>

                <div class="product-detail-divider"></div>

                <!-- DESCRIPTION -->
                <p
                    class="product-detail-description"
                    id="product-detail-description"
                >
                    {{ $product->description ?? 'Modern clothing designed for a new generation.' }}
                </p>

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
                >
                    ADD TO CART
                </button>

            </div>

        </section>

    </main>

</body>
</html>
