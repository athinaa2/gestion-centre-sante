<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/account.php'));
            Route::middleware('web')->group(base_path('routes/admin_catalogue.php'));
            Route::middleware('web')->group(base_path('routes/public.php'));
            Route::middleware('web')->group(base_path('routes/admin_users.php'));
            Route::middleware('web')->group(base_path('routes/doctor.php'));
            Route::middleware('web')->group(base_path('routes/appointments.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
        ]);
        // Après un changement de mot de passe, les autres sessions sont déconnectées.
        $middleware->authenticateSessions();
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureAccountIsActive::class);
    })
        ->withExceptions(function (Exceptions $exceptions) {
        // Journalise les accès refusés (403), puis laisse Laravel afficher la page d'erreur.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() === 403) {
                try {
                    $route = $request->route()?->getName();

                    \App\Models\AuditLog::record('access_denied', 'failure', null, $route ? mb_substr($route, 0, 60) : null);
                } catch (\Throwable $erreur) {
                    report($erreur); // un journal en panne ne doit pas casser la page 403
                }
            }

            return null;
        });
    })->create();
