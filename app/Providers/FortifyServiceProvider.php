<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Même réponse que l'e-mail existe ou non : on ne révèle pas les comptes.
        $this->app->bind(FailedPasswordResetLinkRequestResponse::class, fn () => new class implements FailedPasswordResetLinkRequestResponse {
            public function toResponse($request)
            {
                return back()->with('status', __('passwords.sent'));
            }
        });
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->make(\Illuminate\Contracts\Http\Kernel::class)->appendMiddlewareToGroup('web', \App\Http\Middleware\ExigerDoubleAuthentification::class);
        Fortify::loginView(fn () => view('auth.login'));

        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot-password'));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.reset-password', ['request' => $request]));

        Fortify::twoFactorChallengeView(fn () => view('auth.two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => view('auth.confirm-password'));

        // RG11 : un compte désactivé ne peut pas se connecter.
        // Même message d'erreur que pour un mauvais mot de passe (pas d'énumération de comptes).
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->input(Fortify::username()))->first();

            if ($user && $user->is_active && Hash::check($request->input('password'), $user->password)) {
                return $user;
            }

            return null;
        });

        Event::listen(Login::class, fn (Login $event) => $event->user->forceFill(['last_login_at' => now()])->saveQuietly());

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            // 5 essais par compte et par IP, 20 par IP (essais sur plusieurs comptes).
            return [
                Limit::perMinute(5)->by(app(LoginRateLimiter::class)->throttleKeyFor($request)),
                Limit::perMinute(20)->by('login-ip|'.$request->ip()),
            ];
        });

        // Récupération et changement de mot de passe.
        RateLimiter::for('mot-de-passe', function (Request $request) {
            $route = $request->route()->getName();
            $qui = $request->user()?->id ?? $request->ip();
            $limites = [Limit::perMinute(5)->by($route.'|'.$qui)];

            if ($route === 'password.email') {
                // 3 demandes par adresse, pour ne pas inonder une boîte e-mail.
                $limites[] = Limit::perMinute(3)->by('adresse|'.Str::lower((string) $request->input('email')));
            }

            return $limites;
        });

        // Les routes sont déclarées par Fortify : on leur ajoute la limite une fois chargées.
        $this->app->booted(function () {
            Route::getRoutes()->refreshNameLookups();

            foreach (['password.email', 'password.update', 'user-password.update'] as $nom) {
                Route::getRoutes()->getByName($nom)?->middleware('throttle:mot-de-passe');
            }
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });
    }
}
