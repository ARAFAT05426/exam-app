<?php

use App\Models\Page;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';
require __DIR__ . '/guest.php';
require __DIR__ . '/user.php';
require __DIR__ . '/admin.php';

// IMPORTANT: This catch-all route must be at the very end
Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('page.show');
