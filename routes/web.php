<?php

use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\ProductCategoryController;
use App\Http\Controllers\admin\EmailSettingController;
use App\Http\Controllers\admin\ProductBrandController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Models\Page;

Route::get('/', function () {

    $meta = Page::where('slug', '/')->first();

    return view('pages.guest.welcome', [
        'meta' => $meta,
    ]);
})->name('home');

Route::resource('products', ProductController::class);

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', function () {
        return view('pages.guest.checkout.index');
    })->name('index');

    Route::get('/success', function () {
        return view('pages.guest.checkout.success');
    })->name('success');

    Route::get('/failed', function () {
        return view('pages.guest.checkout.failed');
    })->name('failed');
});

Route::get('/faqs', function () {
    return view('pages.guest.faqs');
})->name('faqs');

Route::get('/about-us', function () {
    $page = Page::where('slug', 'about-us')->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('about');

Route::get('/flash-deals', function () {
    return view('pages.guest.flash-deal');
})->name('flash-deal');

Route::get('/track-order', function () {
    return view('pages.guest.track-order');
})->name('track-order');

Route::get('/privacy-policy', function () {
    $page = Page::where('slug', 'privacy-policy')->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('privacy');

Route::get('/terms-and-conditions', function () {
    $page = Page::where('slug', 'terms-and-conditions')->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('terms');

Route::get('/refund-and-return', function () {

    $page = Page::where('slug', 'refund-and-return')->firstOrFail();

    return view('pages.guest.show', compact('page'));
})->name('refund');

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
    Route::resource('/orders', OrderController::class);
    Route::resource('/coupons', CouponController::class);
});

Route::prefix('/site')->name('site.')->group(function () {
    Route::resource('/banners', BannerController::class);
    Route::resource('/pages', PageController::class);
    Route::resource('/faqs', FaqController::class);
});

Route::prefix('/settings')->name('settings.')->group(function () {
    Route::get('/site', [SiteSettingController::class, 'edit'])->name('edit');
    Route::get('/email', [EmailSettingController::class, 'edit'])->name('email.edit');
});

require __DIR__ . '/auth.php';
