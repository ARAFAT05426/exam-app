<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;
use App\Models\Page;

require __DIR__ . '/auth.php';
require __DIR__ . '/guest.php';
require __DIR__ . '/user.php';
require __DIR__ . '/admin.php';

Route::controller(ImageController::class)->prefix('image')->name('image.')->group(function () {
    Route::post('/upload', 'upload')->name('upload');
    Route::post('/update', 'update')->name('update');
    Route::delete('/delete', 'delete')->name('delete');
    Route::get('/all', 'all')->name('all'); // Add this route
});

// IMPORTANT: This catch-all route must be at the very end
Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('page.show');
