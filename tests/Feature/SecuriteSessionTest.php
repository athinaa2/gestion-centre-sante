<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecuriteSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_anciennes_sessions_tombent_apres_un_changement_de_mot_de_passe(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/home')->assertOk();

        // Mot de passe changé depuis un autre appareil.
        $user->forceFill(['password' => Hash::make('un-autre-mot-de-passe')])->save();

        $this->get('/home')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_celui_qui_change_son_mot_de_passe_reste_connecte(): void
    {
        $this->actingAs(User::factory()->create())->get('/home');

        $this->put('/user/password', [
            'current_password' => 'password',
            'password' => 'un-nouveau-mot-de-passe',
            'password_confirmation' => 'un-nouveau-mot-de-passe',
        ])->assertSessionHasNoErrors();

        $this->get('/home')->assertOk();
    }

    public function test_les_routes_non_prevues_sont_fermees(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/user/profile-information', [])->assertNotFound();
        $this->get('/passkeys/login/options')->assertNotFound();
    }

    public function test_le_cookie_de_session_est_protege(): void
    {
        config(['session.secure' => true]);

        $cookie = $this->get('/login')->getCookie(config('session.cookie'), false);

        $this->assertTrue($cookie->isHttpOnly());
        $this->assertTrue($cookie->isSecure());
        $this->assertSame('lax', $cookie->getSameSite());
    }
}
