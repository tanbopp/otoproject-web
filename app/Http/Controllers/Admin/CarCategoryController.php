<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CarCategoryController extends Controller
{
    public function index()
    {
        $carCategories = CarCategory::withCount('products')->latest()->get();
        return view('admin.car-categories.index', compact('carCategories'));
    }

    public function create()
    {
        return view('admin.car-categories.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('car-categories', 'public');
        }

        CarCategory::create($validated);

        return redirect()->route('admin.car-categories.index')->with('success', 'Kategori mobil berhasil ditambahkan.');
    }

    public function edit(CarCategory $carCategory)
    {
        return view('admin.car-categories.form', compact('carCategory'));
    }

    public function update(Request $request, CarCategory $carCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            if ($carCategory->image) {
                Storage::disk('public')->delete($carCategory->image);
            }
            $validated['image'] = $request->file('image')->store('car-categories', 'public');
        }

        $carCategory->update($validated);

        return redirect()->route('admin.car-categories.index')->with('success', 'Kategori mobil berhasil diperbarui.');
    }

    public function destroy(CarCategory $carCategory)
    {
        if ($carCategory->image) {
            Storage::disk('public')->delete($carCategory->image);
        }

        $carCategory->delete();

        return redirect()->route('admin.car-categories.index')->with('success', 'Kategori mobil berhasil dihapus.');
    }
}
