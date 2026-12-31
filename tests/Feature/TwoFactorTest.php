<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private function code(User $user): string
    {
        return (new Google2FA)->getCurrentOtp(Fortify::currentEncrypter()->decrypt($user->fresh()->two_factor_secret));
    }

    private function activer(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);
        $this->post('/user/two-factor-authentication');
        $this->get('/security/two-factor')->assertOk()->assertSee('<svg', false);
        $this->post('/user/confirmed-two-factor-authentication', ['code' => $this->code($user)])
            ->assertSessionHasNoErrors();
        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);
        $this->post('/logout');

        return $user->fresh();
    }

    public function test_la_page_exige_de_confirmer_le_mot_de_passe(): void
    {
        $this->actingAs(User::factory()->create())->get('/security/two-factor')
            ->assertRedirect('/user/confirm-password');
        $this->get('/user/confirm-password')->assertOk();
    }

    public function test_la_connexion_demande_le_code(): void
    {
        $user = $this->activer();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/two-factor-challenge');
        $this->assertGuest();
        $this->get('/two-factor-challenge')->assertOk();

        $this->post('/two-factor-challenge', ['code' => '000000']);
        $this->assertGuest();

        // Le code déjà utilisé à l'activation ne peut pas resservir.
        cache()->flush();
        $this->post('/two-factor-challenge', ['code' => $this->code($user)])->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_un_code_de_secours_ne_sert_qu_une_fois(): void
    {
        $user = $this->activer();
        $secours = $user->recoveryCodes()[0];

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->post('/two-factor-challenge', ['recovery_code' => $secours])->assertRedirect('/home');

        $this->assertNotContains($secours, $user->fresh()->recoveryCodes());
    }
}
