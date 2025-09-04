<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/dashboard')->middleware('auth')->name('dashboard.')->group(function () {
    Route::get('/', fn() => view('pages.user.index'))->name('index');
    Route::get('/orders', fn() => view('pages.user.orders'))->name('orders');
    Route::get('/profile', fn() => view('pages.user.profile'))->name('profile');
});
