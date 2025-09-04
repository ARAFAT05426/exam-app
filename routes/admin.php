<?php

use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\ProductCategoryController;
use App\Http\Controllers\admin\ProductBrandController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\ContackController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\admin\EmailSettingController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\admin\ReviewController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SiteSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('/admin')->middleware([])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', fn() => view('pages.admin.index'))->name('index');

    // Resource routes
    Route::resource('/products', AdminProductController::class);
    Route::resource('/categories', ProductCategoryController::class);
    Route::resource('/brands', ProductBrandController::class);
    Route::resource('/coupons', CouponController::class);
    Route::resource('/reviews', ReviewController::class);
    Route::resource('/contacts', ContackController::class);

    // Orders with status filtering
    Route::prefix('/orders')->name('orders.')->group(function () {
        // Status routes first (to avoid conflicts with resource {order})
        Route::get('/pending', [OrderController::class, 'pending'])->name('pending');
        Route::get('/processing', [OrderController::class, 'processing'])->name('processing');
        Route::get('/shipped', [OrderController::class, 'shipped'])->name('shipped');
        Route::get('/delivered', [OrderController::class, 'delivered'])->name('delivered');
        Route::get('/cancelled', [OrderController::class, 'cancelled'])->name('cancelled');

        // Orders resource
        Route::resource('/', OrderController::class)->parameters(['' => 'order']);

        // Sub-resources under /orders (this seems misplaced - consider moving)
    });

    // Uploads
    Route::get('/uploads', fn() => view('pages.admin.uploads.index'))->name('uploads');
});

// Site management routes (consider if these belong in admin instead)
Route::prefix('/site')->middleware([])->name('site.')->group(function () {
    Route::resource('/banners', BannerController::class);
    Route::resource('/pages', PageController::class);
    Route::resource('/faqs', FaqController::class);
});


Route::prefix('/settings')->middleware([])->name('settings.')->group(function () {
    Route::get('/site', [SiteSettingController::class, 'edit'])->name('edit');
    Route::get('/email', [EmailSettingController::class, 'edit'])->name('email.edit');
});
