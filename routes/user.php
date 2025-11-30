<?php

use App\Models\ExamAttempt;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Route;
use App\Models\Package;
use App\Models\Subscription;

Route::prefix('/dashboard')->middleware(['auth'])->name('user.dashboard.')->group(function () {
    Route::get('/', fn() => view('pages.user.index'))->name('index');
    Route::get('/exams', fn() => view('pages.user.exams.index'))->name('exams');
    Route::get('/exams-overview/{slug}', function (string $slug) {
        try {
            $package = Package::where('slug', $slug)
                // ->active()
                ->firstOrFail();

            return view('pages.user.exams.overview', compact('package'));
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

            return view('pages.user.exams.exam', compact('package'));
        } catch (ModelNotFoundException $e) {
            abort(404, 'Exam package not found.');
        } catch (\Exception $e) {
            abort(500, 'An error occurred while retrieving the exam package.');
        }
    })->name('exam');
    Route::get('/results', fn() => view('pages.user.results.index'))->name('results');
    Route::get('/results/{id}', function (string $id) {
        try {
            $attempt = ExamAttempt::findOrFail($id);

            return view('pages.user.results.show', compact('attempt'));
        } catch (\Exception $e) {
            return redirect()
                ->route('user.dashboard.index')
                ->withErrors(['failed' => 'Failed to load attempt details. Please try again.']);
        }
    })->name('results.show');
    Route::get('/subscriptions', fn() => view('pages.user.subscriptions.index'))->name('subscriptions');
    Route::get('/subscriptions/{id}', function (string $id) {
        try {
            $subscription = Subscription::findOrFail($id);

            return view('pages.user.subscriptions.show', compact('subscription'));
        } catch (\Exception $e) {
            return redirect()
                ->route('user.dashboard.index')
                ->withErrors(['failed' => 'Failed to load subscription details. Please try again.']);
        }
    })->name('subscriptions.show');
    Route::get('/profile', fn() => view('pages.user.profile'))->name('profile');
});
