<?php
// AppServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\QueryException;
use App\Models\SiteSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                // Check if the site_settings table exists
                if (Schema::hasTable('site_settings')) {
                    $site_setting = Cache::rememberForever('site_settings', function () {
                        return SiteSetting::firstOrCreate();
                    });

                    // Dynamically set app name if site_name exists
                    if (!empty($site_setting->site_name)) {
                        config(['app.name' => $site_setting->site_name]);
                    }
                } else {
                    // Fallback when table doesn't exist (during migrations)
                    $site_setting = new SiteSetting();
                }
            } catch (QueryException $e) {
                // Fallback when database connection fails or tables don't exist
                $site_setting = new SiteSetting();
            }

            $view->with('site_setting', $site_setting);
        });
    }
}
