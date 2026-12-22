<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        //
        Password::defaults(function () {
            // return Password::min(8)
            //     ->letters()      // At least one letter
            //     ->mixedCase()    // At least one uppercase and one lowercase letter
            //     ->numbers()      // At least one number
            //     ->symbols()      // At least one symbol
            //     ->uncompromised(); // Checks against known data leaks via Have I Been Pwned API

            $rule = Password::min(8);

            return $this->app->environment('production')
                ? $rule->mixedCase()->numbers()->symbols()->uncompromised()
                : $rule;
        });
    }
}
