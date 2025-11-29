<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Models\Page;
use App\Models\Blog;
use App\Models\Package;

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

Route::get('/blogs', function () {
    try {
        $page = Page::where('slug', 'blogs')->first();
        return view('pages.guest.blogs.index', compact('page'));
    } catch (\Exception $e) {
        // Catch any other exceptions and show an error page
        abort(500, 'An error occurred while retrieving the service.');
    }
})->name('blogs.index');

Route::get('/blogs/{slug}', function (string $slug) {
    try {
        // Fetch the service based on slug and status
        $blog = Blog::where('slug', $slug)
            ->active()
            ->firstOrFail();

        return view('pages.guest.blogs.show', compact('blog'));
    } catch (ModelNotFoundException $e) {
        // Handle blog not found
        abort(404, 'blog not found.');
    } catch (\Exception $e) {
        // Catch any other exceptions and show an error page
        abort(500, 'An error occurred while retrieving the blog.');
    }
})->name('blogs.show');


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

Route::get('/checkout/{slug}', function (string $slug) {
    try {
        $package = Package::where('slug', $slug)
            // ->active()
            ->firstOrFail();

        return view('pages.guest.checkout', compact('package'));
    } catch (ModelNotFoundException $e) {
        abort(404, 'Exam package not found.');
    } catch (\Exception $e) {
        abort(500, 'An error occurred while retrieving the exam package.');
    }
})->middleware(['auth'])->name('checkout');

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
