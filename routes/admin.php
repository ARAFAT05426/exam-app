<?php

use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\ProductCategoryController;
use App\Http\Controllers\admin\ProductBrandController;
use App\Http\Controllers\admin\ContackController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\ReviewController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\PageController;
use App\Models\EmailSetting;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

Route::prefix('/admin')->middleware([])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', function () {
        try {
            return view('pages.admin.index');
        } catch (\Throwable $e) {
            Log::error("Admin Dashboard Error: " . $e->getMessage());
            abort(500, "Something went wrong while loading the dashboard.");
        }
    })->name('index');

    // Resource routes
    Route::resource('/products', AdminProductController::class);
    Route::resource('/categories', ProductCategoryController::class);
    Route::resource('/brands', ProductBrandController::class);
    Route::resource('/coupons', CouponController::class);
    Route::resource('/reviews', ReviewController::class);
    Route::resource('/contacts', ContackController::class);

    // Orders with status filtering
    Route::prefix('/orders')->name('orders.')->group(function () {
        Route::get('/pending', [OrderController::class, 'pending'])->name('pending');
        Route::get('/processing', [OrderController::class, 'processing'])->name('processing');
        Route::get('/shipped', [OrderController::class, 'shipped'])->name('shipped');
        Route::get('/delivered', [OrderController::class, 'delivered'])->name('delivered');
        Route::get('/cancelled', [OrderController::class, 'cancelled'])->name('cancelled');

        Route::resource('/', OrderController::class)->parameters(['' => 'order']);
    });

    // Uploads
    Route::get('/uploads', function () {
        try {
            return view('pages.admin.uploads.index');
        } catch (\Throwable $e) {
            Log::error("Uploads Page Error: " . $e->getMessage());
            abort(500, "Something went wrong while loading uploads.");
        }
    })->name('uploads');
});

// Site management routes
Route::prefix('/site')->middleware([])->name('site.')->group(function () {
    Route::resource('/banners', BannerController::class);
    Route::resource('/pages', PageController::class);
    Route::resource('/faqs', FaqController::class);
});

Route::prefix('/settings')->middleware([])->name('settings.')->group(function () {
    // Site settings
    Route::get('/site', function () {
        try {
            $site = SiteSetting::firstOrCreate();
            return view('pages.admin.setting.edit', compact('site'));
        } catch (\Throwable $e) {
            Log::error("Site Settings Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load site settings. Please try again.']);
        }
    })->name('edit');

    // Email settings
    Route::get('/email', function () {
        try {
            $email = EmailSetting::firstOrCreate();
            return view('pages.admin.setting.email.edit', compact('email'));
        } catch (\Throwable $e) {
            Log::error("Email Settings Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load email settings. Please try again.']);
        }
    })->name('email.edit');

    // Change password
    Route::get('/change-password', function () {
        try {
            return view('pages.admin.setting.change-password');
        } catch (\Throwable $e) {
            Log::error("Change Password Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load change password page. Please try again.']);
        }
    })->name('change-password');
});
