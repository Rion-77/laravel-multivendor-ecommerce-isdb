@extends('frontend.layouts.app')

@section('title', $product->name)



@section('content')
    @php
        $productImages = $product->getMedia('product_image');
        $mainProductImage = $productImages->first();
        $basePrice = (float) $product->base_price;
        $offerPrice = (float) $product->offer_price;
        $hasOffer = $basePrice > 0 && $offerPrice > 0 && $offerPrice < $basePrice;
        $displayPrice = $hasOffer ? $offerPrice : $basePrice;
    @endphp

    <main class="container product-detail">
        <nav class="product-detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('homepage') }}">Home</a>
            <span class="mx-1 text-muted">›</span>
            <span class="text-muted">Product Details</span>
        </nav>

        <div class="product-detail-grid">
            <div class="product-gallery">
                @if ($productImages->count() > 1)
                    <div class="product-gallery-thumbnails" aria-label="Product image gallery">
                        @foreach ($productImages as $image)
                            <button type="button"
                                class="product-gallery-thumbnail {{ $loop->first ? 'is-active' : '' }}"
                                data-product-image="{{ $image->getUrl() }}"
                                aria-label="Show product image {{ $loop->iteration }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                <img src="{{ $image->getUrl('thumbnail') }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
                <div class="product-gallery-main">
                    <img id="product-main-image"
                        src="{{ $mainProductImage ? $mainProductImage->getUrl() : $product->getFirstMediaUrl('product_image') }}"
                        alt="{{ $product->name }}">
                </div>
            </div>

            <aside class="product-purchase-column">
                <div class="product-purchase-sticky">
                    <section class="product-purchase-card" aria-label="Purchase options and seller information">
                        <div class="product-price-card">
                            <div class="product-price-card-heading">
                                <span class="product-price-current">৳{{ number_format($displayPrice, 0) }}</span>
                                @if ($hasOffer)
                                    <del class="product-price-old ms-2">৳{{ number_format($basePrice, 0) }}</del>
                                @endif
                            </div>
                            <div class="product-price-card-body">
                                <div class="d-flex align-items-center justify-content-center product-purchase-actions gap-2">
                                    <div class="input-group quantity product-detail-quantity">
                                        <button type="button" class="btn btn-sm btn-minus bg-white border"
                                            aria-label="Decrease quantity"><i class="fa fa-minus"></i></button>
                                        <input type="number" min="1" value="1"
                                            class="form-control form-control-sm text-center cart-item-input" aria-label="Quantity">
                                        <button type="button" class="btn btn-sm btn-plus bg-white border"
                                            aria-label="Increase quantity"><i class="fa fa-plus"></i></button>
                                    </div>
                                    <x-frontend.buttons.add-to-card :product="$product" :price="$displayPrice" />
                                </div>
                            </div>
                        </div>

                        <div class="product-detail-vendor small">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-store text-primary me-2"></i>
                                    <span>Sold by
                                        <a href="{{ route('frontend.vendors.show', $vendor) }}" class="text-decoration-none">
                                            <strong>{{ $vendor->shop_name }}</strong>
                                        </a>
                                    </span>
                            </div>
                            @if ($product->category)
                                <div class="mb-1">
                                    <a href="{{ route('frontend.products.index', ['filter' => ['category_id' => $product->category->id]]) }}"
                                        class="d-inline-flex align-items-center text-decoration-none">
                                        <img class="category-icon me-2" src="{{ $product->category->icon_url }}" alt="">
                                        <span>{{ $product->category->name }}</span>
                                    </a>
                                </div>
                            @endif
                            @if ($product->brand)
                                <div><i class="fas fa-certificate text-primary me-2"></i>{{ $product->brand->name }}</div>
                            @endif
                            <div class="d-flex align-items-center mt-2 pt-2 border-top">
                                <i class="fas fa-money-bill-wave text-primary me-2" aria-hidden="true"></i>
                                <span>Cash on delivery charge</span>
                                <strong class="ms-auto text-primary">৳120</strong>
                            </div>
                        </div>
                    </section>
                </div>
            </aside>

            <section class="product-detail-summary">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <h1 class="mb-1">{{ $product->name }}</h1>
                        <div class="product-detail-rating" aria-label="Product rating">
                            @for ($star = 0; $star < 5; $star++)
                                <i class="fas fa-star" aria-hidden="true"></i>
                            @endfor
                        </div>
                    </div>
                    <i class="far fa-heart product-detail-favorite" aria-hidden="true"></i>
                </div>

                <table class="product-detail-specs mt-3">
                    <tbody>
                        @if ($product->category)
                            <tr>
                                <th>Category</th>
                                <td>
                                    <a href="{{ route('frontend.products.index', ['filter' => ['category_id' => $product->category->id]]) }}"
                                        class="text-decoration-none">{{ $product->category->name }}</a>
                                </td>
                            </tr>
                        @endif
                        @if ($product->brand)
                            <tr>
                                <th>Brand</th>
                                <td>{{ $product->brand->name }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Sold by</th>
                            <td>
                                <a href="{{ route('frontend.vendors.show', $vendor) }}"
                                    class="text-decoration-none">{{ $vendor->shop_name }}</a>
                            </td>
                        </tr>
                        <tr>
                            <th>Product ID</th>
                            <td>{{ $product->id }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-3">
                    <span class="small fw-semibold">Share this product</span>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <button type="button" class="btn btn-sm btn-light product-copy-link"
                            aria-label="Copy product link" title="Copy link">
                            <i class="far fa-copy"></i>
                        </button>
                        <a class="btn btn-sm btn-success text-white"
                            href="https://wa.me/?text={{ urlencode($product->name . ' ' . url()->current()) }}"
                            target="_blank" rel="noopener" aria-label="Share on WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a class="btn btn-sm btn-primary text-white"
                            href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                            target="_blank" rel="noopener" aria-label="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <span class="small text-muted" id="product-share-status" aria-live="polite"></span>
                    </div>
                </div>
            </section>

            <section class="product-detail-tabs">
                <nav class="nav nav-tabs" aria-label="Product information">
                    <button class="nav-link active" id="product-description-tab" data-bs-toggle="tab"
                        data-bs-target="#product-description" type="button" role="tab"
                        aria-controls="product-description" aria-selected="true">Product Description</button>
                    <button class="nav-link" id="product-reviews-tab" data-bs-toggle="tab"
                        data-bs-target="#product-reviews" type="button" role="tab"
                        aria-controls="product-reviews" aria-selected="false">Reviews</button>
                </nav>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="product-description" role="tabpanel"
                        aria-labelledby="product-description-tab">
                        <h5 class="fw-bold">Details</h5>
                        <p class="mb-0">{{ $product->description }}</p>
                    </div>
                    <div class="tab-pane fade" id="product-reviews" role="tabpanel"
                        aria-labelledby="product-reviews-tab">
                        <h5 class="fw-bold">Reviews</h5>
                        <p class="mb-0">There are no reviews to display yet.</p>

                        <form action="#" class="mt-4">
                            <h5 class="fw-bold mb-4">Leave a Reply</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Your Name *" aria-label="Your name">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Your Email *" aria-label="Your email">
                                </div>
                                <div class="col-12">
                                    <textarea name="review" class="form-control" rows="5"
                                        placeholder="Your Review *" aria-label="Your review"></textarea>
                                </div>
                                <div class="col-12 d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <span>Please rate:</span>
                                        <span class="text-secondary" aria-label="5 star rating">
                                            @for ($star = 0; $star < 5; $star++)
                                                <i class="fa fa-star"></i>
                                            @endfor
                                        </span>
                                    </div>
                                    <button type="button" class="btn border border-secondary text-primary rounded-pill px-4">
                                        Post Comment
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>

        <section class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0">Related products</h2>
            </div>
            <div class="vesitable">
                <div class="owl-carousel vegetable-carousel justify-content-center">
                    @forelse ($related_products as $relatedProduct)
                        <x-frontend.products.market-card :product="$relatedProduct" />
                    @empty
                        <x-frontend.no-data text="No products found..." />
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection

@section('scripts')
    <script>
        document.addEventListener('click', async function (event) {
            const thumbnail = event.target.closest('.product-gallery-thumbnail');
            if (thumbnail) {
                const mainImage = document.getElementById('product-main-image');
                if (mainImage) {
                    mainImage.src = thumbnail.dataset.productImage;
                }

                document.querySelectorAll('.product-gallery-thumbnail').forEach(function (button) {
                    const isActive = button === thumbnail;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
            }

            const copyButton = event.target.closest('.product-copy-link');
            if (copyButton) {
                const status = document.getElementById('product-share-status');
                if (!navigator.clipboard) {
                    status.textContent = 'Copy is not available in this browser.';
                    return;
                }

                try {
                    await navigator.clipboard.writeText(window.location.href);
                    status.textContent = 'Link copied.';
                } catch (error) {
                    status.textContent = 'Could not copy the link. Copy it from the address bar.';
                }
            }
        });
    </script>
@endsection
