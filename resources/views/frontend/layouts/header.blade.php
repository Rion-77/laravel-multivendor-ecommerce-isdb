<header class="market-header">
    <div class="market-header-main">
        <div class="container market-header-row">
            <a href="{{ route('homepage') }}" class="market-brand" aria-label="ShopSphere home">
                <img src="{{ asset('img/logo.webp') }}" class="img-fluid market-logo" alt="ShopSphere marketplace">
            </a>

            <form action="{{ route('frontend.products.index') }}" method="GET" class="market-search" role="search">
                <label class="visually-hidden" for="market-search">Search products</label>
                <input id="market-search" type="search" name="filter[name]"
                    placeholder="Search products, brands and stores">
                <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
            </form>

            <div class="market-header-actions">
                @guest
                    <a href="{{ route('admin.login') }}" class="market-account-link" aria-label="Sign in"><i
                            class="far fa-user" aria-hidden="true"></i><span>Admin Login</span></a>
                    {{-- <a href="{{ route('register') }}" class="market-register-link">Join</a> --}}
                @else
                    <a href="{{ route('admin.dashboard') }}" class="market-account-link" aria-label="Account"><i
                            class="far fa-user" aria-hidden="true"></i><span>Account</span></a>
                @endguest
                <a href="{{ route('cart') }}" class="market-cart-link" aria-label="Shopping cart">
                    <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                    <span>Cart</span>
                    <span class="cart-item-counter market-cart-count" aria-label="Items in cart">0</span>
                </a>
            </div>
        </div>
    </div>

    <nav class="market-nav" aria-label="Main navigation">
        <div class="container market-nav-row">
            <a href="{{ route('frontend.products.index') }}"><i class="fas fa-bars me-2"></i>Shop all</a>
            <a href="{{ request()->routeIs('homepage') ? '#deals' : route('homepage') . '#deals' }}">Today's deals</a>
            <a href="{{ route('frontend.vendors.index') }}">Top vendors</a>
            <a href="{{ request()->routeIs('homepage') ? '#new-arrivals' : route('homepage') . '#new-arrivals' }}">New
                arrivals</a>
            <a href="{{ request()->routeIs('homepage') ? '#categories' : route('homepage') . '#categories' }}">All
                categories</a>
            <a href="{{ route('become-vendor') }}" class="market-sell-link"><i class="fas fa-store me-2"></i>Sell on
                ShopSphere</a>
        </div>
    </nav>
</header>
