<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * La double authentification est obligatoire pour l'administrateur et le radiologue.
 * Tant qu'elle n'est pas confirmée, seules les pages nécessaires à son activation restent ouvertes.
 */
class ExigerDoubleAuthentification
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user
            && in_array($user->role, ['admin', 'doctor'], true)
            && ! $user->two_factor_confirmed_at
            && ! $request->routeIs('security.two-factor', 'two-factor.*', 'password.confirm*', 'logout')) {
            return redirect()->route('security.two-factor');
        }

        return $next($request);
    }
}
