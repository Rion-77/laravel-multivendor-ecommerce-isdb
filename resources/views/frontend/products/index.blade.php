@extends('frontend.layouts.app')

@section('content')
    <div class="product-catalog">
        <div class="container">
            <div class="product-catalog-layout">
                <button class="btn btn-primary catalog-filter-toggle d-md-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#catalogFilters"
                    aria-controls="catalogFilters">
                    <i class="fas fa-sliders-h me-2"></i>Filters
                </button>
                <aside class="catalog-sidebar offcanvas offcanvas-start" id="catalogFilters"
                    tabindex="-1" aria-labelledby="catalogFiltersLabel">
                    <div class="offcanvas-header d-md-none">
                        <h2 class="offcanvas-title" id="catalogFiltersLabel">Filters</h2>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                            aria-label="Close filters"></button>
                    </div>
                    <div class="offcanvas-body catalog-filter-offcanvas-body">
                    <section class="catalog-filter-card">
                        <h2 class="catalog-filter-title">Price Range</h2>
                        <div class="catalog-filter-body">
                            @php
                                $minPrice = request('filter.min_price', 0);
                                $maxPrice = request('filter.max_price', 5000);
                            @endphp

                            <form method="GET" id="priceForm" action="{{ route('frontend.products.index') }}">
                                <div class="range-slider">
                                    <div class="range-track"></div>
                                    <div class="range-fill" id="rangeFill"></div>
                                    <input type="range" id="minRange" min="0" max="5000" step="10"
                                        value="{{ $minPrice }}">
                                    <input type="range" id="maxRange" min="0" max="5000" step="10"
                                        value="{{ $maxPrice }}">
                                </div>

                                <div class="catalog-price-inputs d-flex justify-content-between gap-3">
                                    <input type="number" class="form-control text-center" id="minInput"
                                        name="filter[min_price]" min="0" max="5000" step="10"
                                        value="{{ $minPrice }}" aria-label="Minimum price">
                                    <input type="number" class="form-control text-center" id="maxInput"
                                        name="filter[max_price]" min="0" max="5000" step="10"
                                        value="{{ $maxPrice }}" aria-label="Maximum price">
                                </div>
                                <button type="submit" class="btn btn-primary catalog-price-apply">Apply</button>

                                @if (request('filter.category_id'))
                                    <input type="hidden" name="filter[category_id]"
                                        value="{{ request('filter.category_id') }}">
                                @endif
                                @if (request('filter.name'))
                                    <input type="hidden" name="filter[name]" value="{{ request('filter.name') }}">
                                @endif
                                @if (request('sort'))
                                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                                @endif
                            </form>
                        </div>
                    </section>

                    <section class="catalog-filter-card">
                        <h2 class="catalog-filter-title">Categories</h2>
                        <div class="catalog-filter-body">
                            <ul class="list-unstyled fruite-categorie catalog-categories">
                                @forelse ($categories as $category)
                                    <li>
                                        <div class="d-flex justify-content-between fruite-name">
                                            <a href="{{ route('frontend.products.index', ['filter' => ['category_id' => $category->id]]) }}">
                                                <img class="category-icon me-2" src="{{ $category->icon_url }}"
                                                    alt="">{{ $category->name }}
                                            </a>
                                            <span>({{ $category->products_count }})</span>
                                        </div>
                                    </li>
                                @empty
                                @endforelse
                            </ul>
                        </div>
                    </section>

                    <section class="catalog-filter-card">
                        <h2 class="catalog-filter-title">Search</h2>
                        <div class="catalog-filter-body catalog-search">
                            <form method="GET" action="{{ route('frontend.products.index') }}">
                                <div class="input-group w-100">
                                    <input type="search" class="form-control" placeholder="Keywords"
                                        aria-label="Search products" name="filter[name]"
                                        value="{{ request('filter.name') }}">
                                    <button type="submit" class="input-group-text" aria-label="Search">
                                        <i class="fa fa-search" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </section>
                    </div>
                </aside>

                <main class="catalog-results">
                    <div class="catalog-toolbar">
                        <div class="ms-auto catalog-toolbar-controls">
                            {{-- <div class="catalog-toolbar-control">
                                <label for="catalog-show">Show:</label>
                                <select id="catalog-show" aria-label="Products to show">
                                    <option selected>12</option>
                                    <option>20</option>
                                    <option>40</option>
                                </select>
                            </div> --}}
                            <div class="catalog-toolbar-control">
                                <label for="catalog-sort">Sort By:</label>
                                <form method="GET" action="{{ route('frontend.products.index') }}">
                                    @foreach (request()->query('filter', []) as $key => $value)
                                        <input type="hidden" name="filter[{{ $key }}]" value="{{ $value }}">
                                    @endforeach
                                    <select id="catalog-sort" name="sort" aria-label="Sort products">
                                        <option value="" @selected(!request('sort'))>Default</option>
                                        <option value="base_price" @selected(request('sort') === 'base_price')>
                                            Price: Low to High
                                        </option>
                                        <option value="-base_price" @selected(request('sort') === '-base_price')>
                                            Price: High to Low
                                        </option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="market-product-grid market-product-grid--catalog">
                        @forelse ($products as $product)
                            <x-frontend.products.market-card :product="$product" />
                        @empty
                            <x-frontend.no-data text="No products found..." />
                        @endforelse
                    </div>
                    <div class="row">
                        <x-frontend.pagination :for="$products" />
                    </div>
                </main>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('catalog-sort').addEventListener('change', function() {
            this.form.submit();
        });

        const minRange = document.getElementById('minRange');
        const maxRange = document.getElementById('maxRange');
        const minInput = document.getElementById('minInput');
        const maxInput = document.getElementById('maxInput');
        const fill = document.getElementById('rangeFill');
        const LIMIT = parseInt(maxRange.max);

        function updateFill() {
            const min = parseInt(minRange.value);
            const max = parseInt(maxRange.value);
            fill.style.left = (min / LIMIT * 100) + '%';
            fill.style.width = ((max - min) / LIMIT * 100) + '%';
        }

        function fromSliders(changed) {
            let min = parseInt(minRange.value);
            let max = parseInt(maxRange.value);

            if (min > max) {
                if (changed === 'min') {
                    min = max;
                    minRange.value = min;
                } else {
                    max = min;
                    maxRange.value = max;
                }
            }

            minInput.value = min;
            maxInput.value = max;
            updateFill();
        }

        function fromInputs() {
            let min = Math.max(0, parseInt(minInput.value) || 0);
            let max = Math.min(LIMIT, parseInt(maxInput.value) || LIMIT);
            if (min > max) min = max;

            minRange.value = min;
            maxRange.value = max;
            updateFill();
        }

        minRange.addEventListener('input', () => fromSliders('min'));
        maxRange.addEventListener('input', () => fromSliders('max'));
        minInput.addEventListener('change', fromInputs);
        maxInput.addEventListener('change', fromInputs);

        document.getElementById('priceForm').addEventListener('submit', function() {
            if (parseInt(minInput.value) <= 0) minInput.disabled = true;
            if (parseInt(maxInput.value) >= LIMIT) maxInput.disabled = true;
        });

        // Re-enable inputs if the user presses the browser Back button
        window.addEventListener('pageshow', function() {
            minInput.disabled = false;
            maxInput.disabled = false;
        });

        updateFill();
    </script>
@endsection
