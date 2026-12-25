@props(['product', 'class' => ''])

@php
    $basePrice = (float) $product->base_price;
    $offerPrice = (float) $product->offer_price;
    $hasOffer = $basePrice > 0 && $offerPrice > 0 && $offerPrice < $basePrice;
    $price = $hasOffer ? $offerPrice : $basePrice;
    $discountPercent = $hasOffer ? (int) round((($basePrice - $offerPrice) / $basePrice) * 100) : 0;
@endphp

<article class="market-product-card {{ $class }}">
    <div class="market-product-image-wrap">
        <a href="{{ route('frontend.products.show', $product) }}" aria-label="View {{ $product->name }}">
            <img class="market-product-image" src="{{ productImage($product) }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        @if ($hasOffer)
            <span class="market-product-badge">-{{ $discountPercent }}%</span>
        @endif
    </div>

    @if ($product->category)
        <span class="market-product-meta">{{ $product->category->name }}</span>
    @endif
    <a href="{{ route('frontend.products.show', $product) }}" class="market-product-name">{{ $product->name }}</a>
    <div class="market-product-rating" role="img" aria-label="5 out of 5 stars">
        @for ($star = 0; $star < 5; $star++)
            <i class="fas fa-star" aria-hidden="true"></i>
        @endfor
    </div>

    <div class="market-product-price">
        <strong>৳{{ number_format($price, 0) }}</strong>
        @if ($hasOffer)
            <del>৳{{ number_format($basePrice, 0) }}</del>
        @endif
    </div>

    <x-frontend.buttons.add-to-card :product="$product" :price="$price" />
</article>
