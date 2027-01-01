<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Compte de démonstration (développement uniquement)
        User::unguarded(fn () => User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'first_name' => 'User',
                'last_name' => 'Test',
                'role' => 'patient',
                'is_active' => true,
                'password' => 'password',
            ]
        ));
    }
}