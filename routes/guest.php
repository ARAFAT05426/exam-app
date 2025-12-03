<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Models\Page;
use App\Models\Blog;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    try {
        $page = Page::where('slug', '/')->first();
        return view('pages.guest.welcome', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Home Page Error: " . $e->getMessage());
        abort(500, "Something went wrong while loading the home page.");
    }
})->name('home');


/*
|--------------------------------------------------------------------------
| Blogs
|--------------------------------------------------------------------------
*/
Route::get('/blogs', function () {
    try {
        $page = Page::where('slug', 'blogs')->first();
        return view('pages.guest.blogs.index', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Blogs Page Error: " . $e->getMessage());
        abort(500, 'Unable to load blogs.');
    }
})->name('blogs.index');

Route::get('/blogs/{slug}', function ($slug) {
    try {
        $blog = Blog::where('slug', $slug)->active()->firstOrFail();
        return view('pages.guest.blogs.show', compact('blog'));
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        abort(404, 'Blog not found.');
    } catch (\Throwable $e) {
        Log::error("Blog View Error: " . $e->getMessage());
        abort(500, 'Unable to load blog.');
    }
})->name('blogs.show');


/*
|--------------------------------------------------------------------------
| Dynamic Pages (DB powered)
|--------------------------------------------------------------------------
*/
Route::get('/about-us', function () {
    try {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        return view('pages.guest.about-us', compact('page'));
    } catch (\Throwable $e) {
        Log::error("About Us Page Error: " . $e->getMessage());
        abort(500, "Unable to load About Us page.");
    }
})->name('about');

Route::get('/faqs', function () {
    try {
        $page = Page::where('slug', 'faqs')->firstOrFail();
        return view('pages.guest.faqs', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Faqs Page Error: " . $e->getMessage());
        abort(500, "Unable to load Faqs page.");
    }
})->name('faqs');

Route::get('/contact-us', function () {
    try {
        $page = Page::where('slug', 'contact')->firstOrFail();
        return view('pages.guest.contact', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Contact Page Error: " . $e->getMessage());
        abort(500, "Unable to load Contact.");
    }
})->name('contact');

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
        Log::error("Terms Page Error: " . $e->getMessage());
        abort(500, "Unable to load Terms & Conditions.");
    }
})->name('terms');

Route::get('/refund-and-return', function () {
    try {
        $page = Page::where('slug', 'refund-and-return')->firstOrFail();
        return view('pages.guest.show', compact('page'));
    } catch (\Throwable $e) {
        Log::error("Refund & Return Page Error: " . $e->getMessage());
        abort(500, "Unable to load Refund & Return page.");
    }
})->name('refund');


/*
|--------------------------------------------------------------------------
| Static Pages (no DB)
|--------------------------------------------------------------------------
*/

Route::get('/success', fn() => view('pages.guest.success'))->name('success');

Route::get('/failed', fn() => view('pages.guest.failed'))->name('failed');
