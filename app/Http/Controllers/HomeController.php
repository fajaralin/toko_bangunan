<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $products = Product::latest()->take(12)->get();
        
        // Fetch active slides and ensure there's a fallback if no dynamic slides are available
        $slides = \App\Models\Slide::where('is_active', true)->orderBy('order')->get();
        
        $reviews = \App\Models\Review::where('is_active', true)->latest()->get();

        return view('home', compact('categories', 'products', 'slides', 'reviews'));
    }
}
