<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PortfolioController as FrontendPortfolioController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\CareerController as FrontendCareerController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\ContactController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/', [FrontendPortfolioController::class, 'index'])->name('index');
    Route::get('/{slug}', [FrontendPortfolioController::class, 'show'])->name('show');
});

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [FrontendBlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [FrontendBlogController::class, 'show'])->name('show');
});

Route::prefix('karir')->name('career.')->group(function () {
    Route::get('/', [FrontendCareerController::class, 'index'])->name('index');
    Route::get('/{slug}', [FrontendCareerController::class, 'show'])->name('show');
    Route::post('/{career}/apply', [FrontendCareerController::class, 'apply'])->name('apply');
});

Route::prefix('produk')->name('product.')->group(function () {
    Route::get('/', [FrontendProductController::class, 'index'])->name('index');
    Route::get('/kategori/{slug}', [FrontendProductController::class, 'category'])->name('category');
    Route::get('/{slug}', [FrontendProductController::class, 'show'])->name('show');
});

Route::prefix('kontak')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'send'])->name('send');
});

// Admin Routes
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('products', ProductController::class);
    Route::resource('product-categories', ProductCategoryController::class);
    Route::resource('portfolios', PortfolioController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('careers', CareerController::class);
    Route::resource('pages', PageController::class);
    
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('/', [SettingController::class, 'update'])->name('update');
    });
});

require __DIR__.'/auth.php';