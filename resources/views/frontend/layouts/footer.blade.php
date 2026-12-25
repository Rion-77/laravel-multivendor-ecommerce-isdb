<!-- Footer Start -->
<footer class="container-fluid bg-primary text-white footer pt-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <div class="footer-item">
                    <a href="{{ route('homepage') }}" aria-label="ShopSphere home" class="d-inline-block mb-3">
                        <img src="{{ asset('img/logo.webp') }}" class="img-fluid market-logo"
                            alt="ShopSphere marketplace">
                    </a>
                    <p class="mb-0">Discover products from independent vendors across the ShopSphere marketplace.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="d-flex flex-column text-start footer-item">
                    <h4 class="text-white mb-3">Shop</h4>
                    <a class="btn-link" href="{{ route('homepage') }}">Home</a>
                    <a class="btn-link" href="{{ route('frontend.products.index') }}">All Products</a>
                    <a class="btn-link" href="{{ route('frontend.vendors.index') }}">All Vendors</a>
                    <a class="btn-link" href="{{ route('cart') }}">Shopping Cart</a>
                    <a class="btn-link" href="{{ route('checkout') }}">Checkout</a>
                    <a class="btn-link" href="{{ route('contact-us') }}">Contact Us</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="d-flex flex-column text-start footer-item">
                    <h4 class="text-white mb-3">Marketplace</h4>
                    <a class="btn-link" href="{{ route('become-vendor') }}">Become a Vendor</a>
                    @guest
                        <a class="btn-link" href="{{ route('admin.login') }}">Admin Login</a>
                    @else
                        <a class="btn-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-item">
                    <h4 class="text-white mb-3">Address</h4>
                    <p class="mb-0">
                        <i class="fas fa-map-marker-alt text-secondary me-2"></i>
                        24 Gulshan Avenue, Gulshan-1, Dhaka 1212, Bangladesh
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright bg-primary py-4">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <span class="text-white">
                    <a class="text-white text-decoration-none" href="{{ route('homepage') }}">
                        <i class="fas fa-copyright text-white me-2"></i>ShopSphere
                    </a>
                    {{ date('Y') }}. All rights reserved.
                </span>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->
