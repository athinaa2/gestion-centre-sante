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
        // 12 caractères minimum, sans règle de composition, refus des mots de passe déjà divulgués.
        // 72 : limite de bcrypt.
        Password::defaults(fn () => Password::min(12)->max(72)->uncompromised());
    }
}
