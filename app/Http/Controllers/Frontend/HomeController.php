<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->limit(8)->get();
        $productRelations = ['category'];
        $products = Product::with($productRelations)->orderByDesc('id')->limit(15)->get();
        $sliderProducts = Product::with($productRelations)->inRandomOrder()->limit(3)->get();
        $deals = Product::with($productRelations)
            ->whereColumn('offer_price', '<', 'base_price')
            ->orderByRaw('(base_price - offer_price) DESC')
            ->limit(5)
            ->get();

        return view('frontend.home', compact('categories', 'deals', 'products', 'sliderProducts'));
    }
}
