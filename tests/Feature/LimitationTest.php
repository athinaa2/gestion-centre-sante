<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LimitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_demandes_de_lien_sont_limitees_par_adresse(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/forgot-password', ['email' => 'cible@example.com'])->assertStatus(302);
        }

        $this->post('/forgot-password', ['email' => 'cible@example.com'])->assertStatus(429);
    }

    public function test_la_reinitialisation_est_limitee(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/reset-password', [])->assertStatus(302);
        }

        $this->post('/reset-password', [])->assertStatus(429);
    }

    public function test_les_essais_de_l_ancien_mot_de_passe_sont_limites(): void
    {
        $this->actingAs(User::factory()->create());

        for ($i = 0; $i < 5; $i++) {
            $this->put('/user/password', ['current_password' => 'faux'])->assertStatus(302);
        }

        $this->put('/user/password', ['current_password' => 'faux'])->assertStatus(429);
    }

    public function test_la_connexion_est_limitee_par_ip(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->post('/login', ['email' => "compte$i@example.com", 'password' => 'faux'])->assertStatus(302);
        }

        $this->post('/login', ['email' => 'autre@example.com', 'password' => 'faux'])->assertStatus(429);
    }
}
