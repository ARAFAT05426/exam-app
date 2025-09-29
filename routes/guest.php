<?php

use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Page;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Livewire\Volt\Volt;

// Home page
Route::get('/', function () {
    try {
        $page = Page::where('slug', '/')->first();
        return view('pages.guest.welcome', ['page' => $page]);
    } catch (\Throwable $e) {
        Log::error("Home Page Error: " . $e->getMessage());
        abort(500, "Something went wrong while loading the home page.");
    }
})->name('home');

// Products
Route::resource('products', ProductController::class);

// Wishlist & Compare (Volt)
Volt::route('wishlist', 'pages.guest.wishlist')->name('wishlist');
Volt::route('compare', 'pages.guest.compare')->name('compare');

// Checkout routes
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', function () {
        try {
            return view('pages.guest.checkout.index');
        } catch (\Throwable $e) {
            Log::error("Checkout Error: " . $e->getMessage());
            abort(500, "Unable to load checkout.");
        }
    })->name('index');

    Route::get('/success', function () {
        try {
            return view('pages.guest.checkout.success');
        } catch (\Throwable $e) {
            Log::error("Checkout Success Error: " . $e->getMessage());
            abort(500, "Unable to load checkout success page.");
        }
    })->name('success');

    Route::get('/failed', function () {
        try {
            return view('pages.guest.checkout.failed');
        } catch (\Throwable $e) {
            Log::error("Checkout Failed Error: " . $e->getMessage());
            abort(500, "Unable to load checkout failed page.");
        }
    })->name('failed');
});

// Static pages
Route::get('/faqs', function () {
    try {
        return view('pages.guest.faqs');
    } catch (\Throwable $e) {
        Log::error("FAQs Page Error: " . $e->getMessage());
        abort(500, "Unable to load FAQs.");
    }
})->name('faqs');

Route::get('/contact-us', function () {
    try {
        return view('pages.guest.contact');
    } catch (\Throwable $e) {
        Log::error("Contact Page Error: " . $e->getMessage());
        abort(500, "Unable to load contact page.");
    }
})->name('contact');

Route::get('/track-order', function () {
    try {
        return view('pages.guest.track-order');
    } catch (\Throwable $e) {
        Log::error("Track Order Page Error: " . $e->getMessage());
        abort(500, "Unable to load track order page.");
    }
})->name('track-order');

// Dynamic pages with slugs
Route::get('/about-us', function () {
    try {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        return view('pages.guest.about-us', compact('page'));
    } catch (\Throwable $e) {
        Log::error("About Us Page Error: " . $e->getMessage());
        abort(500, "Unable to load About Us page.");
    }
})->name('about');

Route::get('/privacy-policy', function () {
    try {
        $page = Page::where('slug', 'privacy-policy')->firstOrFail();
        return view('pages.guest.show', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Privacy Policy Error: " . $e->getMessage());
        abort(500, "Unable to load Privacy Policy.");
    }
})->name('privacy');

Route::get('/terms-and-conditions', function () {
    try {
        $page = Page::where('slug', 'terms-and-conditions')->firstOrFail();
        return view('pages.guest.show', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Terms & Conditions Error: " . $e->getMessage());
        abort(500, "Unable to load Terms & Conditions.");
    }
})->name('terms');

Route::get('/refund-and-return', function () {
    try {
        $page = Page::where('slug', 'refund-and-return')->firstOrFail();
        return view('pages.guest.show', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Refund & Return Error: " . $e->getMessage());
        abort(500, "Unable to load Refund & Return page.");
    }
})->name('refund');

// Development/Testing routes (remove in production)
if (app()->environment(['local', 'staging'])) {
    Route::get('/test-email', function () {
        try {
            $order = Order::factory()->make([
                'payment_status' => 'paid',
                'subtotal' => 1500,
                'discount' => 100,
                'shipping_cost' => 50,
                'tax' => 120,
                'total' => 1570,
            ]);
            return view('emails.order-confirmation', compact('order'));
        } catch (\Throwable $e) {
            Log::error("Test Email View Error: " . $e->getMessage());
            abort(500, "Unable to render test email.");
        }
    });

    Route::get('/send-test-email', function () {
        try {
            $order = Order::factory()->make();
            Mail::to('arafat05426@gmail.com')->send(new OrderConfirmation($order));
            return 'Email sent!';
        } catch (\Throwable $e) {
            Log::error("Send Test Email Error: " . $e->getMessage());
            abort(500, "Unable to send test email.");
        }
    });
}
