<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    private const NOUVEAU = 'un-nouveau-mot-de-passe';

    protected function setUp(): void
    {
        parent::setUp();

        // Aucun appel réseau : on simule le service des mots de passe divulgués.
        $divulgue = substr(strtoupper(sha1('motdepasse123')), 5);
        Http::fake(['api.pwnedpasswords.com/*' => Http::response($divulgue.':42')]);
    }

    public function test_un_mot_de_passe_trop_court_ou_divulgue_est_refuse(): void
    {
        $user = User::factory()->create();

        foreach (['onze-lettre', 'motdepasse123', str_repeat('a', 73)] as $faible) {
            $this->actingAs($user)->put('/user/password', [
                'current_password' => 'password',
                'password' => $faible,
                'password_confirmation' => $faible,
            ])->assertSessionHasErrorsIn('updatePassword', 'password');
        }

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    private function reinitialiser(User $user, string $token)
    {
        return $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => self::NOUVEAU,
            'password_confirmation' => self::NOUVEAU,
        ]);
    }

    public function test_le_lien_est_envoye_et_fonctionne(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->get('/forgot-password')->assertOk();
        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($n) use ($user) {
            $this->get('/reset-password/'.$n->token)->assertOk();
            $this->reinitialiser($user, $n->token)->assertSessionHasNoErrors();

            return Hash::check(self::NOUVEAU, $user->fresh()->password);
        });
    }

    public function test_un_e_mail_inconnu_recoit_la_meme_reponse(): void
    {
        $this->post('/forgot-password', ['email' => 'inconnu@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('passwords.sent'));
    }

    public function test_un_jeton_invalide_est_refuse(): void
    {
        $user = User::factory()->create();

        $this->reinitialiser($user, 'faux-jeton')->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_un_jeton_expire_est_refuse(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->travel(61)->minutes();

        $this->reinitialiser($user, $token)->assertSessionHasErrors('email');
    }

    public function test_le_changement_exige_l_ancien_mot_de_passe(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/password/change')->assertOk();

        foreach (['', 'faux'] as $ancien) {
            $this->put('/user/password', [
                'current_password' => $ancien,
                'password' => self::NOUVEAU,
                'password_confirmation' => self::NOUVEAU,
            ])->assertSessionHasErrorsIn('updatePassword', 'current_password');
        }

        $this->put('/user/password', [
            'current_password' => 'password',
            'password' => self::NOUVEAU,
            'password_confirmation' => self::NOUVEAU,
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check(self::NOUVEAU, $user->fresh()->password));
    }
}
