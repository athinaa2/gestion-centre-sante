<?php

namespace App\Listeners;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Laravel\Fortify\Events\TwoFactorAuthenticationFailed;

// Détecté automatiquement par Laravel : ne PAS l'enregistrer ailleurs (lignes en double).
class JournaliserAuthentification
{
    public function handleLogin(Login $event): void
    {
        AuditLog::record('login_success', 'success', $event->user->getAuthIdentifier());
    }

    public function handleFailed(Failed $event): void
    {
        // Seul l'e-mail sert à retrouver le compte. Le mot de passe n'est jamais écrit.
        $userId = $event->user?->getAuthIdentifier()
            ?? User::where('email', $event->credentials['email'] ?? null)->value('id');

        AuditLog::record('login_failed', 'failure', $userId);
    }

    public function handleLogout(Logout $event): void
    {
        if ($event->user) {
            AuditLog::record('logout', 'success', $event->user->getAuthIdentifier());
        }
    }

    public function handleTwoFactorFailed(TwoFactorAuthenticationFailed $event): void
    {
        AuditLog::record('two_factor_failed', 'failure', $event->user->getAuthIdentifier());
    }
}
