<?php

namespace App\Http\Controllers;

use App\Models\CarCategory;
use App\Models\Category;
use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $carCategories = CarCategory::withCount('products')->get();

        $query = Product::where('is_active', true)
            ->with(['galleryImages', 'category', 'carCategory']);

        if (request('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', request('category')));
        }

        if (request('car')) {
            $query->whereHas('carCategory', fn($q) => $q->where('slug', request('car')));
        }

        if (request('search')) {
            $search = request('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->latest()->paginate(24);

        $featuredProducts = Product::where('is_active', true)
            ->with(['galleryImages', 'category'])
            ->latest()
            ->take(10)
            ->get();

        // Rolling banner: up to 25 active products with images, random order
        $bannerProducts = Product::where('is_active', true)
            ->has('galleryImages')
            ->with(['galleryImages' => fn($q) => $q->orderBy('sort_order')->limit(1)])
            ->latest()
            ->take(25)
            ->get()
            ->map(fn($p) => [
                'src'  => asset('storage/' . $p->galleryImages->first()->image),
                'name' => $p->name,
                'url'  => route('shop.show', $p),
            ])->values()->all();

        // Widget grid (homepage only — no filter active): top 4 products per category
        $widgetProducts = collect();
        if (!request('category') && !request('car') && !request('search')) {
            $widgetProducts = Product::where('is_active', true)
                ->whereNotNull('category_id')
                ->with(['galleryImages' => fn($q) => $q->orderBy('sort_order')->limit(1)])
                ->latest()
                ->get()
                ->groupBy('category_id')
                ->map(fn($grp) => $grp->take(4));
        }

        return view('pages.shop', compact('categories', 'carCategories', 'products', 'featuredProducts', 'bannerProducts', 'widgetProducts'));
    }

    public function show(Product $product)
    {
        $product->load(['galleryImages', 'bannerImages', 'category', 'carCategory']);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['galleryImages', 'category', 'carCategory'])
            ->take(8)
            ->get();

        $categories = Category::withCount('products')->get();
        $carCategories = CarCategory::withCount('products')->get();

        return view('pages.shop-detail', compact('product', 'relatedProducts', 'categories', 'carCategories'));
    }
}
