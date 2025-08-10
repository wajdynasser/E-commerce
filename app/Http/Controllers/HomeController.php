<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class HomeController extends Controller
{
    
    public function index()
    {
        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->with(['brand', 'categories', 'images', 'mainImage'])
            ->withSum('variants as total_stock', 'quantity')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::query()
            ->active()
            ->whereNull('parent_id')
            ->with('children')
            ->take(6)
            ->get();

        $brands = Brand::query()
            ->active()
            ->orderBy('name')
            ->take(5)
            ->get();

        return view('home', compact('featuredProducts', 'categories', 'brands'));
    }
}
