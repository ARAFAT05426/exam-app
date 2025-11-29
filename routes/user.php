<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Route;
use App\Models\Package;

Route::prefix('/dashboard')->middleware(['auth'])->name('user.dashboard.')->group(function () {
    Route::get('/', fn() => view('pages.user.index'))->name('index');
    Route::get('/exams', fn() => view('pages.user.exams'))->name('exams');
    Route::get('/exams-overview/{slug}', function (string $slug) {
        try {
            $package = Package::where('slug', $slug)
                // ->active()
                ->firstOrFail();

            return view('pages.user.exam-overview', compact('package'));
        } catch (ModelNotFoundException $e) {
            abort(404, 'Exam package not found.');
        } catch (\Exception $e) {
            abort(500, 'An error occurred while retrieving the exam package.');
        }
    })->name('exams-overview');
    Route::get('/exams/{slug}', function (string $slug) {
        try {
            $package = Package::where('slug', $slug)
                // ->active()
                ->firstOrFail();

            return view('pages.user.exam', compact('package'));
        } catch (ModelNotFoundException $e) {
            abort(404, 'Exam package not found.');
        } catch (\Exception $e) {
            abort(500, 'An error occurred while retrieving the exam package.');
        }
    })->name('exam');
    Route::get('/orders', fn() => view('pages.user.orders'))->name('orders');
    Route::get('/profile', fn() => view('pages.user.profile'))->name('profile');
});
