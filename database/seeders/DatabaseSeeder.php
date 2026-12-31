<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Compte de démonstration (développement uniquement).
     * firstOrCreate : on peut relancer `php artisan db:seed` sans erreur "Duplicate entry".
     * Avant le rendu final : remplacer 'password' par une valeur lue dans .env (DEMO_PASSWORD).
     */
    public function run(): void
    {
        User::unguarded(fn () => User::firstOrCreate(
            ['email' => 'sara@example.com'],
            [
                'first_name' => 'Sara',
                'last_name' => 'Test',
                'role' => 'patient',
                'is_active' => true,
                'password' => 'password',
            ]
        ));
    }
}
