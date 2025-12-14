<?php

namespace App\Providers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Rules\CheckAge;
use App\Models\AppSettings;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Validator::extend('check_age', function ($attribute, $value, $parameters, $validator) {
            $checkAgeRule = new CheckAge();
            return $checkAgeRule->passes($attribute, $value);
        });

        // Share app settings with all views
        View::composer('*', function ($view) {
            // Cache app settings for 60 minutes to reduce database queries
            $appSettings = Cache::remember('app_settings', 3600, function () {
                try {
                    return AppSettings::getAllSettings();
                } catch (\Exception $e) {
                    // Return default values if table doesn't exist or query fails
                    return [
                        'app_name' => 'DOPI Student Information Management System',
                        'app_logo' => null,
                        'app_email' => 'admin@tesda.edu.ph',
                        'app_phone' => '(02) 8888-8888',
                        'app_address' => 'TESDA Complex, East Service Road, Taguig City'
                    ];
                }
            });

            $view->with('appSettings', $appSettings);
        });
    }
}
