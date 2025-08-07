<?php

use App\Http\Controllers\admin\EmailSettingController;
use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\HeroSlideController;
use App\Http\Controllers\admin\ProductBrandController;
use App\Http\Controllers\admin\ProductCategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteSettingController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $meta = Page::where('slug', '/')->first();

    return view('pages.guest.welcome', [
        'meta' => $meta,
    ]);
})->name('home');

Route::resource('products', ProductController::class);

Route::resource('checkout', CheckoutController::class);

Route::get('/faqs', function () {
    return view('pages.guest.faqs');
})->name('faqs');

Route::get('/flash-deals', function () {
    return view('pages.guest.flash-deal');
})->name('flash-deal');

Route::get('/track-order', function () {
    return view('pages.guest.track-order');
})->name('track-order');

Route::view('dashboard', 'dashboard')
    // ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::prefix('/admin')->name('admin.')->group(function () {
    Route::resource('/products', AdminProductController::class);
    Route::resource('/categories', ProductCategoryController::class);
    Route::resource('/brands', ProductBrandController::class);
});

Route::prefix('/site')->name('site.')->group(function () {
    Route::resource('/hero-slides', HeroSlideController::class);
    Route::resource('/pages', PageController::class);
});

Route::prefix('/settings')->name('settings.')->group(function () {
    Route::get('/site', [SiteSettingController::class, 'edit'])->name('edit');
    Route::get('/email', [EmailSettingController::class, 'edit'])->name('email.edit');
});

require __DIR__ . '/auth.php';
