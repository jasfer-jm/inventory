<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this- {
            URL::forceScheme('https');
        }
        // Strong password policy used by registration AND password change
        // (Breeze calls Password::defaults()).
        Password::defaults(function () {
            $rule = Password::min(12)->letters()->mixedCase()->numbers()->symbols();

            // Have-I-Been-Pwned check only on the real server (needs internet).
            return ($this->app->isProduction() && ! $this->app->runningUnitTests())
                ? $rule->uncompromised()
                : $rule;
        });
    }
}
