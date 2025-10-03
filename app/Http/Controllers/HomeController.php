<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get featured products
        $featuredProducts = Product::where('is_visible', true)
            ->where('is_featured', true)
            ->withCount('reviews')
            ->take(8)
            ->get();

        // Get new arrivals
        $newArrivals = Product::where('is_visible', true)
            ->where('is_new', true)
            ->withCount('reviews')
            ->latest()
            ->take(8)
            ->get();

        // Get bestsellers
        $bestsellers = Product::where('is_visible', true)
            ->where('is_bestseller', true)
            ->withCount('reviews')
            ->take(8)
            ->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'newArrivals' => $newArrivals,
            'bestsellers' => $bestsellers
        ]);
    }
}
