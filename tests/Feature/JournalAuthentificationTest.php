<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class JournalAuthentificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_connexion_reussie_est_journalisee_une_seule_fois(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertDatabaseCount('audit_logs', 1);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'login_success',
            'status' => 'success',
            'ip_address' => '127.0.0.1',
        ]);
    }

    public function test_un_echec_est_journalise_sans_le_mot_de_passe(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-a-ne-pas-ecrire']);

        $this->assertDatabaseCount('audit_logs', 1);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'login_failed',
            'status' => 'failure',
        ]);
        $this->assertStringNotContainsString('secret-a-ne-pas-ecrire', AuditLog::first()->toJson());
    }

    public function test_un_email_inconnu_est_journalise_sans_utilisateur(): void
    {
        $this->post('/login', ['email' => 'inconnu@example.com', 'password' => 'peu-importe']);

        $this->assertDatabaseHas('audit_logs', ['user_id' => null, 'action' => 'login_failed']);
    }

    public function test_la_deconnexion_est_journalisee(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout');

        $this->assertDatabaseHas('audit_logs', ['user_id' => $user->id, 'action' => 'logout']);
    }

    public function test_une_ligne_du_journal_ne_peut_pas_etre_modifiee(): void
    {
        $log = AuditLog::record('login_failed', 'failure');

        $this->expectException(LogicException::class);

        $log->update(['status' => 'success']);
    }
}
