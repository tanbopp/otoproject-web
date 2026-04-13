<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CarCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/products/universal', [PageController::class, 'productsUniversal'])->name('products.universal');
Route::get('/products/custom-fit', [PageController::class, 'productsCustomFit'])->name('products.custom-fit');
Route::get('/products/{slug}', [PageController::class, 'productDetail'])->name('products.detail');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/garage', [PageController::class, 'garage'])->name('garage');
Route::get('/home-service', [PageController::class, 'homeService'])->name('home_service');

// Shop - accessible at garage.{APP_DOMAIN}/shop
Route::domain('garage.' . env('APP_DOMAIN', 'otoproject.test'))->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/shop/{product}', [ShopController::class, 'show'])->name('shop.show');
});

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Panel
Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminMiddleware::class)->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::delete('products/image/{image}', [ProductController::class, 'deleteImage'])->name('products.delete-image');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('car-categories', CarCategoryController::class)->except(['show']);
});
