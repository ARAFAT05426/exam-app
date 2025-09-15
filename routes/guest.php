<?php

use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Page;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Livewire\Volt\Volt;

// Home page
Route::get('/', function () {
    $page = Page::where('slug', '/')->first();
    return view('pages.guest.welcome', ['page' => $page]);
})->name('home');

// Products
Route::resource('products', ProductController::class);

Volt::route('wishlist', 'pages.guest.wishlist')
    ->name('wishlist');

Volt::route('compare', 'pages.guest.compare')
    ->name('compare');

// Checkout routes
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', fn() => view('pages.guest.checkout.index'))->name('index');
    Route::get('/success', fn() => view('pages.guest.checkout.success'))->name('success');
    Route::get('/failed', fn() => view('pages.guest.checkout.failed'))->name('failed');
});

// Static pages
Route::get('/faqs', fn() => view('pages.guest.faqs'))->name('faqs');
Route::get('/contact-us', fn() => view('pages.guest.contact'))->name('contact');
Route::get('/track-order', fn() => view('pages.guest.track-order'))->name('track-order');

// Dynamic pages with specific slugs
Route::get('/about-us', function () {
    $page = Page::where('slug', 'about-us')->firstOrFail();
    return view('pages.guest.about-us', compact('page'));
})->name('about');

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

// Development/Testing routes (remove in production)
if (app()->environment(['local', 'staging'])) {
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
        $order = Order::factory()->make();
        Mail::to('arafat05426@gmail.com')->send(new OrderConfirmation($order));
        return 'Email sent!';
    });
}
