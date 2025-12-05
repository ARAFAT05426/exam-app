<?php

use App\Http\Controllers\admin\CategoriesController;
use App\Http\Controllers\admin\ReviewController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\PagesController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\admin\PackagesController;
use App\Http\Controllers\admin\QuestionsController;
use App\Http\Controllers\admin\SubscriptionsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Models\EmailSetting;
use App\Models\SiteSetting;
use App\Models\Contact;
use App\Models\PaymentGateway;
use App\Models\User;

Route::prefix('/admin')->middleware([])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', function () {
        try {
            return view('pages.admin.index');
        } catch (\Throwable $e) {
            Log::error("Admin Dashboard Error: " . $e->getMessage());
            abort(500, "Something went wrong while loading the dashboard.");
        }
    })->name('index');

    // Resource routes
    Route::resource('/categories', CategoriesController::class);
    Route::resource('/packages', PackagesController::class);
    Route::resource('/questions', QuestionsController::class);
    Route::resource('/subscriptions', SubscriptionsController::class);
    Route::resource('/blogs', BlogController::class);
    Route::resource('/reviews', ReviewController::class);

    Route::get('/users', function () {
        try {
            return view('pages.admin.users.index');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load users. Please try again.']);
        }
    })->name('users.index');

    Route::get('/users/{id}', function (string $id) {
        try {
            $user = User::findOrFail($id);

            return view('pages.admin.users.show', compact('user'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['failed' => 'Failed to load user details. Please try again.']);
        }
    })->name('users.show');

    Route::get('/contacts', function () {
        try {
            return view('pages.admin.contacts.index');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load faqs. Please try again.']);
        }
    })->name('contacts.index');

    Route::get('/contacts/{id}', function (string $id) {
        try {
            $contact = Contact::findOrFail($id);

            return view('pages.admin.contacts.show', compact('contact'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.contacts.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    })->name('contacts.show');

    // Uploads
    Route::get('/uploads', function () {
        try {
            return view('pages.admin.uploads.index');
        } catch (\Throwable $e) {
            Log::error("Uploads Page Error: " . $e->getMessage());
            abort(500, "Something went wrong while loading uploads.");
        }
    })->name('uploads');
});

// Site management routes
Route::prefix('/site')->middleware([])->name('site.')->group(function () {
    Route::resource('/banners', BannerController::class);
    Route::resource('/pages', PagesController::class);
    Route::resource('/faqs', FaqController::class);
});

Route::prefix('settings')->name('settings.')->group(function () {

    // Site settings
    Route::get('/site', function () {
        try {
            $site = SiteSetting::firstOrCreate();
            return view('pages.admin.setting.edit', compact('site'));
        } catch (\Throwable $e) {
            Log::error("Site Settings Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load site settings. Please try again.']);
        }
    })->name('edit');

    // Email settings
    Route::get('/payment-gateways', function () {
        try {
            $gateway = PaymentGateway::firstOrCreate();
            return view('pages.admin.setting.payment-gateways', compact('gateway'));
        } catch (\Throwable $e) {
            Log::error("Email Settings Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load email settings. Please try again.']);
        }
    })->name('payment-gateways');

    // Email settings
    Route::get('/email', function () {
        try {
            $email = EmailSetting::firstOrCreate();
            return view('pages.admin.setting.email.edit', compact('email'));
        } catch (\Throwable $e) {
            Log::error("Email Settings Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load email settings. Please try again.']);
        }
    })->name('email.edit');

    // Change password
    Route::get('/change-password', function () {
        try {
            return view('pages.admin.setting.change-password');
        } catch (\Throwable $e) {
            Log::error("Change Password Error: " . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load change password page. Please try again.']);
        }
    })->name('change-password');
});
