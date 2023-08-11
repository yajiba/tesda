<?php

namespace App\Providers;
use Illuminate\Support\Facades\Validator;
use App\Rules\CheckAge;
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
    }
}
