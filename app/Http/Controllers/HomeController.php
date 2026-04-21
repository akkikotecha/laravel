<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)->where('is_active', true)->latest()->get();
        $trendingProducts = Product::where('is_trending', true)->where('is_active', true)->latest()->get();
        $categories = Category::where('is_active', true)->whereNull('parent_id')->get();

        return view('home', compact('featuredProducts', 'trendingProducts', 'categories'));
    }

    public function about()
    {
        return view('about');
    }
}
