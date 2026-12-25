@extends('frontend.layouts.app')

@section('title', 'Become a Vendor')

@section('content')
    <main class="vendor-page">
        <div class="container">
            <section class="vendor-hero mb-5">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-7">
                        <div class="vendor-hero-content">
                            <span class="text-primary fw-semibold">Grow with ShopSphere</span>
                            <h1 class="mt-2 mb-3 display-5">Sell your products to thousands of buyers</h1>
                            <p class="lead mb-4">Create your vendor store, manage listings and orders, and reach customers across Bangladesh.</p>
                            <a href="#vendor-application" class="btn btn-primary px-4 py-3 text-white">Start selling</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <img src="{{ asset('img/hero-img-1.png') }}" class="vendor-hero-image"
                            alt="Vendor marketplace products">
                    </div>
                </div>
            </section>

            <section class="mb-5" aria-labelledby="vendor-benefits-title">
                <div class="text-center mb-4">
                    <h2 id="vendor-benefits-title">Why sell on ShopSphere?</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="vendor-benefit">
                            <div class="vendor-benefit-icon"><i class="fas fa-users fa-lg"></i></div>
                            <h5>Reach more customers</h5>
                            <p class="mb-0">Make your products visible to an active marketplace audience.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="vendor-benefit">
                            <div class="vendor-benefit-icon"><i class="fas fa-hand-holding-usd fa-lg"></i></div>
                            <h5>Clear pricing</h5>
                            <p class="mb-0">Manage transparent fees and keep track of your earnings.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="vendor-benefit">
                            <div class="vendor-benefit-icon"><i class="fas fa-chart-line fa-lg"></i></div>
                            <h5>Manage everything</h5>
                            <p class="mb-0">Track orders and products from a single vendor dashboard.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="vendor-benefit">
                            <div class="vendor-benefit-icon"><i class="fas fa-headset fa-lg"></i></div>
                            <h5>Vendor support</h5>
                            <p class="mb-0">Get help while setting up your store and fulfilling orders.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-5" aria-labelledby="vendor-steps-title">
                <div class="text-center mb-4">
                    <h2 id="vendor-steps-title">Start selling in three steps</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="vendor-step">
                            <div class="vendor-step-number">01</div>
                            <h5>Apply</h5>
                            <p class="mb-0">Share your business and contact details.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="vendor-step">
                            <div class="vendor-step-number">02</div>
                            <h5>Get verified</h5>
                            <p class="mb-0">Our team reviews your vendor application.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="vendor-step">
                            <div class="vendor-step-number">03</div>
                            <h5>List and sell</h5>
                            <p class="mb-0">Set up your storefront and start receiving orders.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="vendor-application" aria-labelledby="vendor-application-title">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="vendor-form">
                            <h2 id="vendor-application-title" class="text-center mb-2">Vendor application</h2>
                            <p class="text-center text-muted mb-4">Complete the form and our team will contact you.</p>
                            <form action="#" method="GET">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="business-name">Business name</label>
                                        <input id="business-name" name="business_name" type="text"
                                            class="form-control" placeholder="Business name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="contact-person">Contact person</label>
                                        <input id="contact-person" name="contact_person" type="text"
                                            class="form-control" placeholder="Full name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="vendor-email">Email address</label>
                                        <input id="vendor-email" name="email" type="email"
                                            class="form-control" placeholder="name@example.com" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="vendor-phone">Phone number</label>
                                        <input id="vendor-phone" name="phone" type="tel"
                                            class="form-control" placeholder="+880" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="vendor-category">Product category</label>
                                        <select id="vendor-category" name="category" class="form-select" required>
                                            <option value="" selected disabled>Select a category</option>
                                            <option>Electronics</option>
                                            <option>Fashion</option>
                                            <option>Home and Living</option>
                                            <option>Groceries</option>
                                            <option>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="vendor-city">City</label>
                                        <input id="vendor-city" name="city" type="text"
                                            class="form-control" placeholder="City" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="vendor-products">Tell us about your products</label>
                                        <textarea id="vendor-products" name="products" class="form-control"
                                            rows="4" placeholder="Describe the products you plan to sell" required></textarea>
                                    </div>
                                    <div class="col-12 form-check ps-4">
                                        <input class="form-check-input" type="checkbox" id="agree-terms" required>
                                        <label class="form-check-label" for="agree-terms">
                                            I agree to the ShopSphere vendor terms.
                                        </label>
                                    </div>
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-primary px-5 py-3 text-white">
                                            Submit application
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection
