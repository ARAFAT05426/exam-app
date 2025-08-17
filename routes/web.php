<?php

use App\Http\Controllers\admin\ProductController as AdminProductController;
use App\Http\Controllers\admin\ProductCategoryController;
use App\Http\Controllers\admin\EmailSettingController;
use App\Http\Controllers\admin\ProductBrandController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\ContackController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\admin\ReviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use Illuminate\Support\Facades\Route;
use App\Models\Page;
use Illuminate\Support\Facades\Mail;

require __DIR__ . '/auth.php';

Route::get('/', function () {

    $page = Page::where('slug', '/')->first();

    return view('pages.guest.welcome', [
        'page' => $page,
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

Route::get('/test-email', function () {
    $order = Order::factory()->make([
        'payment_status' => 'paid',
        'subtotal' => 1500,
        'discount' => 100,
        'shipping_cost' => 50,
        'tax' => 120,
        'total' => 1570,
    ]);

    return view('emails.order-confirmation', compact('order'));
});

Route::get('/send-test-email', function () {
    $order = Order::factory()->make(); // or fetch a real order

    Mail::to('arafat05426@gmail.com')->send(new OrderConfirmation($order));

    return 'Email sent!';
});

Route::get('/faqs', function () {
    return view('pages.guest.faqs');
})->name('faqs');

Route::get('/about-us', function () {
    $page = Page::where('slug', 'about-us')->firstOrFail();
    return view('pages.guest.about-us', compact('page'));
})->name('about');

Route::get('/contact-us', function () {
    return view('pages.guest.contact');
})->name('contact');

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

Route::prefix('/dashboard')->middleware('auth')->name('dashboard.')->group(function () {
    Route::get('/', function () {
        return view('pages.user.index');
    })->name('index');

    Route::get('/orders', function () {
        return view('pages.user.orders');
    })->name('orders');

    Route::get('/profile', function () {
        return view('pages.user.profile');
    })->name('profile');
});

Route::prefix('/admin')->middleware('auth')->name('admin.')->group(function () {

    // Dashboard - Index route
    Route::get('/', function () {
        return view('pages.admin.index');
    })->name('index');

    Route::resource('/products', AdminProductController::class);
    Route::resource('/categories', ProductCategoryController::class);
    Route::resource('/brands', ProductBrandController::class);
    Route::resource('/coupons', CouponController::class);
    Route::resource('/reviews', ReviewController::class);
    Route::resource('/contacts', ContackController::class);

    // Orders routes
    Route::prefix('/orders')->name('orders.')->group(function () {
        // Status routes first (to avoid conflicts with resource {order})
        Route::get('/pending', [OrderController::class, 'pending'])->name('pending');
        Route::get('/processing', [OrderController::class, 'processing'])->name('processing');
        Route::get('/shipped', [OrderController::class, 'shipped'])->name('shipped');
        Route::get('/delivered', [OrderController::class, 'delivered'])->name('delivered');
        Route::get('/cancelled', [OrderController::class, 'cancelled'])->name('cancelled');

        // Orders resource
        Route::resource('/', OrderController::class)->parameters(['' => 'order']);

        // Other sub-resources under /orders
        Route::resource('/banners', BannerController::class);
        Route::resource('/pages', PageController::class);
        Route::resource('/faqs', FaqController::class);
    });

    // Uploads page
    Route::get('/uploads', function () {
        return view('pages.admin.uploads.index');
    })->name('uploads');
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

// IMPORTANT: This catch-all route must be at the very end
Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('page.show');
