@extends('frontend.layouts.app')

@section('title', 'ShopSphere')



@section('content')
    <main class="market-page">
        <div class="container">
            <section class="market-hero-layout" aria-label="Featured marketplace">
                <nav class="market-category-menu" aria-label="Shop categories">
                    @forelse ($categories->take(6) as $category)
                        <a href="{{ route('frontend.products.index', ['filter' => ['category_id' => $category->id]]) }}">
                            {{-- <img src="{{ $category->getFirstMediaUrl('category_icon') }}" alt=""> --}}
                            <img class="category-icon" src="{{ $category->icon_url }}" alt="">
                            {{-- <i class="fas fa-tag" aria-hidden="true"></i> --}}
                            <span>{{ $category->name }}</span>
                        </a>
                    @empty
                        <a href="{{ route('frontend.products.index') }}">
                            <i class="fas fa-th-large" aria-hidden="true"></i>
                            <span>Browse all products</span>
                        </a>
                    @endforelse
                    <a href="#categories" class="market-all-categories">
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        <span>All categories</span>
                    </a>
                </nav>

                @if ($sliderProducts->isNotEmpty())
                    <div id="featuredProductCarousel" class="carousel slide market-hero-carousel" data-bs-ride="carousel" aria-label="Featured products">
                        <div class="carousel-indicators">
                            @foreach ($sliderProducts as $product)
                                <button type="button" data-bs-target="#featuredProductCarousel" data-bs-slide-to="{{ $loop->index }}"
                                    class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach ($sliderProducts as $product)
                                @php
                                    $basePrice = (float) $product->base_price;
                                    $offerPrice = (float) $product->offer_price;
                                    $price = $offerPrice > 0 && $offerPrice < $basePrice ? $offerPrice : $basePrice;
                                @endphp
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <a class="market-hero-link" href="{{ route('frontend.products.show', $product) }}" aria-label="Shop {{ $product->name }}">
                                        <img class="market-hero-image" src="{{ asset('img/slider-image-' . $loop->iteration . '.avif') }}" alt="" fetchpriority="{{ $loop->first ? 'high' : 'auto' }}">
                                        <span class="visually-hidden">Shop {{ $product->name }} for ৳{{ number_format($price, 0) }}</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if ($sliderProducts->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#featuredProductCarousel" data-bs-slide="prev" aria-label="Previous product">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#featuredProductCarousel" data-bs-slide="next" aria-label="Next product">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="market-hero-carousel">
                        <div class="carousel-item active">
                            <a class="market-hero-link" href="{{ route('frontend.products.index') }}">
                                <img class="market-hero-image" src="{{ asset('img/slider-image-1.avif') }}" alt="">
                                <span class="visually-hidden">Explore products</span>
                            </a>
                        </div>
                    </div>
                @endif
            </section>

            <section class="market-section" id="deals">
                <div class="market-section-heading">
                    <div>
                        <h2>Deals from our sellers</h2>
                        <p>Current offers across the marketplace.</p>
                    </div>
                    <a class="market-section-link" href="{{ route('frontend.products.index') }}">Shop all <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                @if ($deals->isNotEmpty())
                    <div class="market-product-grid">
                        @foreach ($deals as $product)
                            <x-frontend.products.market-card :product="$product" />
                        @endforeach
                    </div>
                @else
                    <x-frontend.no-data text="No discounted products right now. Browse the latest products below." />
                @endif
            </section>

            <section class="market-section" id="categories">
                <div class="market-section-heading">
                    <div>
                        <h2>Shop by category</h2>
                        <p>Find the right thing, faster.</p>
                    </div>
                    <a class="market-section-link" href="{{ route('frontend.products.index') }}">Browse shop <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                @if ($categories->isNotEmpty())
                    <div class="market-categories-grid">
                        @foreach ($categories as $category)
                            <a class="market-category-card" href="{{ route('frontend.products.index', ['filter' => ['category_id' => $category->id]]) }}">
                                <span class="market-category-icon">
                                    <img src="{{ $category->icon_url }}" alt="" loading="lazy">
                                </span>
                                <span class="min-w-0">
                                    <span class="market-category-name d-block">{{ $category->name }}</span>
                                    <span class="market-category-count">{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('item', $category->products_count) }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-frontend.no-data text="Categories will appear here soon." />
                @endif
            </section>

            <section class="market-section" id="new-arrivals">
                <div class="market-section-heading">
                    <div>
                        <h2>Just added to the marketplace</h2>
                        <p>Fresh picks from independent sellers.</p>
                    </div>
                    <a class="market-section-link" href="{{ route('frontend.products.index') }}">View all products <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                @if ($products->isNotEmpty())
                    <div class="market-product-grid">
                        @foreach ($products as $product)
                            <x-frontend.products.market-card :product="$product" />
                        @endforeach
                    </div>
                @else
                    <x-frontend.no-data text="No products found..." />
                @endif
            </section>

        </div>
    </main>
@endsection
