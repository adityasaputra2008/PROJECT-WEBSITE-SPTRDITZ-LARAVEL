@props(['product', 'compact' => false])

@php
    $badges = $product->display_badges ?? [];
@endphp

@if (! empty($badges))
    <div {{ $attributes->merge(['class' => 'product-badge-stack' . ($compact ? ' product-badge-stack--compact' : '')]) }}>
        @foreach ($badges as $badge)
            <span class="product-badge product-badge--{{ $badge['type'] }}">
                {{ $badge['text'] }}
            </span>
        @endforeach
    </div>
@endif