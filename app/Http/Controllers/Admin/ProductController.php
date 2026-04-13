<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCategory;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['galleryImages', 'category', 'carCategory'])
            ->latest()
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $carCategories = CarCategory::all();
        return view('admin.products.form', compact('categories', 'carCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'category_id'       => 'required|exists:categories,id',
            'car_category_id'   => 'nullable|exists:car_categories,id',
            'images'            => 'required|array|min:1',
            'images.*'          => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
            'banner_images'     => 'nullable|array',
            'banner_images.*'   => 'image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $product = Product::create([
            'name'            => $request->input('name'),
            'slug'            => Str::slug($request->input('name')) . '-' . Str::random(5),
            'description'     => $request->input('description'),
            'price'           => $request->input('price'),
            'category_id'     => $request->input('category_id'),
            'car_category_id' => $request->input('car_category_id') ?: null,
            'is_active'       => $request->boolean('is_active'),
        ]);

        foreach ($request->file('images', []) as $i => $file) {
            $product->images()->create([
                'image'      => $file->store('products', 'public'),
                'sort_order' => $i,
                'type'       => 'gallery',
            ]);
        }

        foreach ($request->file('banner_images', []) as $i => $file) {
            $product->images()->create([
                'image'      => $file->store('products/banners', 'public'),
                'sort_order' => $i,
                'type'       => 'banner',
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load(['galleryImages', 'bannerImages']);
        $categories    = Category::all();
        $carCategories = CarCategory::all();
        return view('admin.products.edit', compact('product', 'categories', 'carCategories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'category_id'     => 'required|exists:categories,id',
            'car_category_id' => 'nullable|exists:car_categories,id',
            'images.*'        => 'image|mimes:jpg,jpeg,png,webp|max:20480',
            'banner_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        // Update the product fields explicitly — no mass-assignment surprises
        $product->name            = $request->input('name');
        $product->description     = $request->input('description') ?: null;
        $product->price           = $request->input('price');
        $product->category_id     = $request->input('category_id');
        $product->car_category_id = $request->input('car_category_id') ?: null;
        $product->is_active       = $request->boolean('is_active');
        $product->save();

        // Append new gallery images (up to 25 total)
        if ($request->hasFile('images')) {
            $offset = $product->galleryImages()->count();
            foreach ($request->file('images') as $i => $file) {
                if ($offset + $i >= 25) break;
                $product->images()->create([
                    'image'      => $file->store('products', 'public'),
                    'sort_order' => $offset + $i,
                    'type'       => 'gallery',
                ]);
            }
        }

        // Append new banner images (up to 25 total)
        if ($request->hasFile('banner_images')) {
            $offset = $product->bannerImages()->count();
            foreach ($request->file('banner_images') as $i => $file) {
                if ($offset + $i >= 25) break;
                $product->images()->create([
                    'image'      => $file->store('products/banners', 'public'),
                    'sort_order' => $offset + $i,
                    'type'       => 'banner',
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function deleteImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
