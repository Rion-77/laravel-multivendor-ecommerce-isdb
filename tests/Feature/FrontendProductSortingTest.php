<?php

use App\Models\Product;

it('sorts catalog products by price in either direction', function () {
    Product::factory()->create([
        'name' => 'Expensive product',
        'slug' => 'expensive-product',
        'base_price' => 200,
    ]);
    Product::factory()->create([
        'name' => 'Affordable product',
        'slug' => 'affordable-product',
        'base_price' => 50,
    ]);

    $this->get(route('frontend.products.index', ['sort' => 'base_price']))
        ->assertOk()
        ->assertSeeInOrder(['Affordable product', 'Expensive product']);

    $this->get(route('frontend.products.index', ['sort' => '-base_price']))
        ->assertOk()
        ->assertSeeInOrder(['Expensive product', 'Affordable product']);
});

it('shows the empty state when a product search has no matches', function () {
    $this->get(route('frontend.products.index', ['filter' => ['name' => 'no matching product']]))
        ->assertOk()
        ->assertSee('No products found...');
});
