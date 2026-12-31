<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/login')->assertOk()->assertSee('Se connecter');
    }

    public function test_connexion_valide_avec_nouvelle_session(): void
    {
        $user = User::factory()->create();
        $this->get('/login');
        $avant = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/home');

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($avant, session()->getId());
    }

    public function test_le_message_d_erreur_ne_revele_pas_si_le_compte_existe(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'inconnu@example.com'] as $email) {
            $this->post('/login', ['email' => $email, 'password' => 'mauvais'])
                ->assertSessionHasErrors(['email' => __('auth.failed')]);
            $this->assertGuest();
        }
    }

    public function test_blocage_apres_cinq_echecs(): void
    {
        $data = ['email' => 'cible@example.com', 'password' => 'mauvais'];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', $data)->assertStatus(302);
        }

        $this->post('/login', $data)->assertStatus(429);
    }

    public function test_la_derniere_connexion_est_enregistree(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_deconnexion(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/home')->assertRedirect('/login');
    }

    public function test_l_inscription_publique_est_fermee(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_un_compte_desactive_ne_peut_pas_se_connecter(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => __('auth.failed')]);

        $this->assertGuest();
    }

    public function test_les_secrets_2fa_ne_sortent_pas_dans_le_json(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret-de-test',
            'two_factor_recovery_codes' => 'codes-de-test',
        ]);

        $this->assertArrayNotHasKey('two_factor_secret', $user->toArray());
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $user->toArray());
    }
}
