<?php

use App\Http\Controllers\ImageController;
use App\Http\Controllers\SlugController;
use Illuminate\Support\Facades\Route;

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
Route::get('/{slug}', [SlugController::class, 'show'])->name('slug.show');
